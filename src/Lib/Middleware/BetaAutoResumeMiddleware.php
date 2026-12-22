<?php

declare(strict_types=1);

namespace Anthropic\Lib\Middleware;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Core\BaseClient;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\APIConnectionException;
use Anthropic\Core\Exceptions\APIStatusException;
use Anthropic\Core\Exceptions\APITimeoutException;
use Anthropic\Core\Exceptions\RetryableException;
use Anthropic\Core\Implementation\DiscoveredHttpClient;
use Anthropic\Core\Implementation\GeneratorStream;
use Anthropic\Core\Util;
use Anthropic\Lib\Helpers\StainlessHelperHeader;
use Anthropic\Middleware;
use Anthropic\RequestOptions;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

/**
 * Finishes turns that stop early, so that one call returns the whole turn.
 *
 * ```php
 * $client = new Client(requestOptions: ['middleware' => [new BetaAutoResumeMiddleware(maxResumes: 3)]]);
 * ```
 *
 * When a response stops at `max_tokens`, the server timeout or `pause_turn`, the middleware resumes the turn: it sends
 * another request that continues where the response stopped.
 *
 * It applies to `create()` and `createStream()` on `$client->beta->messages`, unless the request sets `thread`. To turn
 * it off for one call, pass `resumption: ['type' => 'disabled']`.
 *
 * Other requests, such as `countTokens()` and batches, do not get the `resumption-2026-10-08` beta. If they need it,
 * pass it in `betas`.
 *
 * A thread from `$client->beta->messages->thread()` resumes its turns within the same limits. A tool runner stops at a
 * turn that reaches them.
 *
 * Add this middleware to the `middleware` option directly. If you wrap it in another middleware, threads do not resume
 * and tool runners ignore its limits.
 *
 * `maxTokens` and the timeout apply to each request, not to the whole turn. `usage` is the total of the turn. If more
 * than one model served the turn, `usage` covers only the last one, and `usage->iterations` covers them all.
 *
 * A turn that cannot be resumed is returned as it is, with any block that was cut off in `incompleteContent`. This
 * happens with a small `maxTokens`, for example. `parsedOutput()` returns `null` for an answer that is still cut off,
 * unless a complete text block came before it.
 *
 * List this middleware first for your other middleware to run on each request. If a middleware after it edits the
 * request body, it has to make the same edit each time, or the API can reject the resume with a 400.
 *
 * This middleware cannot be combined with {@see RefusalFallbackMiddleware}. To handle refusals, use the `fallbacks`
 * request param, where it is available. Fallbacks are not tried once a turn resumes. With auto-resume on, a fallback
 * model starts the text again instead of continuing it, so text before a `fallback` block can be repeated after it.
 * To avoid showing it twice, clear the reply's displayed text since the last tool result when that block arrives, and
 * send the history back unchanged.
 *
 * @phpstan-import-type Request from ResumedTurn
 * @phpstan-import-type Event from ResumedTurn
 */
final class BetaAutoResumeMiddleware implements Middleware
{
    /** @var \WeakMap<StreamInterface,true>|null */
    private static ?\WeakMap $handledBodies = null;

    private readonly ?\Closure $shouldResume;

    /**
     * @param int|null $maxResumes The most times to resume one turn. Required unless you pass `$shouldResume`.
     * @param (callable(BetaAutoResumeContext): bool)|null $shouldResume Returns `true` to resume a turn that stopped early, or `false` to get it as it is. Required unless you pass `$maxResumes`.
     */
    public function __construct(private readonly ?int $maxResumes = null, ?callable $shouldResume = null)
    {
        if (null === $maxResumes && null === $shouldResume) {
            throw new \InvalidArgumentException('Expected at least one of `maxResumes` or `shouldResume`.');
        }
        $this->shouldResume = null === $shouldResume ? null : $shouldResume(...);
    }

    /**
     * Code that calls `handle()` itself has to pass `$options` on. Without them, the middleware does nothing.
     * When it is called this way, even with `$options`, threads do not resume and tool runners ignore its limits.
     *
     * @param \Closure(RequestInterface): ResponseInterface $callNext
     */
    public function handle(
        #[\SensitiveParameter]
        RequestInterface $request,
        #[\SensitiveParameter]
        \Closure $callNext,
        ?RequestOptions $options = null,
    ): ResponseInterface {
        $client = $options?->client();
        if (
            null === $client
            || 'POST' !== strtoupper($request->getMethod())
            || 'true' !== ($options->qualifiers()['beta'] ?? null)
            || !str_ends_with($request->getUri()->getPath(), '/v1/messages')
        ) {
            return $callNext($request);
        }

        if (!$request->getBody()->isSeekable()) {
            $request = $request->withBody(self::stream($options, (string) $request->getBody()));
        }
        $body = self::body($request);
        $isFromThreadHelper = StainlessHelperHeader::has($request, StainlessHelperHeader::MESSAGE_THREAD);
        if (isset($body->thread) && !$isFromThreadHelper) {
            return $callNext(self::rewound($request));
        }

        $sent = self::withHeaders($request);
        if (!property_exists($body, 'resumption') && !self::continuesPausedTurn($body->messages)) {
            $body->resumption = (object) ['type' => 'enabled'];
            $sent = $sent->withoutHeader('Content-Length')->withBody(self::stream($options, $body));
        }
        // @phpstan-ignore property.nonObject
        if ('enabled' !== ($body->resumption->type ?? null)) {
            return $callNext(self::rewound($sent));
        }
        if (StainlessHelperHeader::has($request, StainlessHelperHeader::FALLBACK_REFUSAL_MIDDLEWARE)) {
            throw new AnthropicException(RefusalFallbackMiddleware::RESUMPTION_NOT_SUPPORTED);
        }

        $streaming = true === ($body->stream ?? null);

        // The decoded and rewritten copies of a large body would exceed `memory_limit` during a resume.
        unset($body);
        $response = $callNext(self::rewound($sent));
        $sent = $sent->withBody($request->getBody());

        $handled = self::$handledBodies ??= new \WeakMap;
        if ($isFromThreadHelper || $response->getStatusCode() >= 300 || isset($handled[$response->getBody()])) {
            return $response;
        }

        $turn = $this->startTurn($request);
        $resume = static fn (): ResponseInterface => self::resume($turn, $sent, $callNext, $client, $options);

        if ($streaming) {
            $events = $turn->joinEvents(
                self::events($turn, $sent, $response),
                static fn (): \Generator => self::events($turn, $sent, $resume()),
            );
            $response = self::withoutEncoding($response)->withBody(new GeneratorStream(self::encode($events), $response->getBody(), readsNetwork: false));
        } else {
            try {
                $response = self::joinMessages($turn, $sent, $response, $resume, $options);
            } catch (ClientExceptionInterface|RetryableException $e) {
                // So that the client does not start the turn over.
                $options->maxRetries = 0;

                throw $e;
            }
        }
        $handled[$response->getBody()] = true;

        return $response;
    }

    /**
     * @internal
     */
    public static function find(BaseClient $client, ?RequestOptions $options): ?self
    {
        $middleware = [...($client->mergedOptions(null)->middleware ?? []), ...($options->middleware ?? [])];
        foreach (array_reverse($middleware) as $item) {
            if ($item instanceof self) {
                return $item;
            }
        }

        return null;
    }

    /**
     * @internal
     */
    public function startTurn(RequestInterface $request): ResumedTurn
    {
        return new ResumedTurn($request, $this->maxResumes, $this->shouldResume);
    }

    private static function withHeaders(RequestInterface $request): RequestInterface
    {
        $betas = array_filter(array_map('trim', explode(',', $request->getHeaderLine('anthropic-beta'))));

        return StainlessHelperHeader::append($request, StainlessHelperHeader::AUTO_RESUME_MIDDLEWARE)
            ->withHeader('anthropic-beta', implode(',', array_unique([...$betas, AnthropicBeta::RESUMPTION_2026_10_08->value])))
        ;
    }

    /**
     * With resumption enabled, the API continues a paused turn only from a token.
     *
     * @param list<\stdClass&object{content?: string|list<object{type: string}>}> $messages
     */
    private static function continuesPausedTurn(array $messages): bool
    {
        if ([] === $messages) {
            return true;
        }
        $content = $messages[count($messages) - 1]->content ?? [];
        if (is_string($content) || [] === $content) {
            return false;
        }
        $type = $content[count($content) - 1]->type;

        // The leading underscore leaves out client tools.
        return str_ends_with($type, '_tool_use') || str_ends_with($type, '_tool_result');
    }

    /**
     * @param \Closure(): ResponseInterface $resume
     */
    private static function joinMessages(
        #[\SensitiveParameter]
        ResumedTurn $turn,
        #[\SensitiveParameter]
        RequestInterface $request,
        ResponseInterface $response,
        #[\SensitiveParameter]
        \Closure $resume,
        RequestOptions $options,
    ): ResponseInterface {
        while (true) {
            try {
                $json = $response->getBody()->getContents();
                $message = json_decode($json, flags: JSON_THROW_ON_ERROR);
            } catch (\JsonException|\RuntimeException $e) {
                throw DiscoveredHttpClient::readError($response->getBody(), $request, $e);
            }
            $turn->requestID = $response->getHeaderLine('request-id') ?: null;
            // @phpstan-ignore argument.type, argument.type
            $turn->join(get_object_vars($message));
            if (!$turn->startResume()) {
                break;
            }

            $response = $resume();
        }

        return $turn->isResumed()
            ? self::withoutEncoding($response)->withBody(self::stream($options, $turn->message))
            : $response->withBody(self::stream($options, $json));
    }

    /**
     * @param \Closure(RequestInterface): ResponseInterface $callNext
     */
    private static function resume(
        #[\SensitiveParameter]
        ResumedTurn $turn,
        #[\SensitiveParameter]
        RequestInterface $sent,
        #[\SensitiveParameter]
        \Closure $callNext,
        #[\SensitiveParameter]
        BaseClient $client,
        RequestOptions $options,
    ): ResponseInterface {
        $request = $sent->withoutHeader('Content-Length')->withBody(self::stream($options, $turn->continueFrom(self::body($sent))));

        try {
            $response = $client->sendWithRetries(
                $options,
                static fn (int $retryCount): ResponseInterface => $callNext(self::rewound($request)->withHeader('X-Stainless-Retry-Count', (string) $retryCount)),
            );
        } catch (ClientExceptionInterface $e) {
            throw $e instanceof APITimeoutException ? new APITimeoutException($request, previous: $e->getPrevious()) : new APIConnectionException($request, previous: $e);
        }

        return $response->getStatusCode() < 300 ? $response : throw APIStatusException::from($request, $response);
    }

    /**
     * @return \Generator<int,Event>
     */
    private static function events(
        #[\SensitiveParameter]
        ResumedTurn $turn,
        #[\SensitiveParameter]
        RequestInterface $request,
        ResponseInterface $response,
    ): \Generator {
        $turn->requestID = $response->getHeaderLine('request-id') ?: null;
        $rows = Util::decodeContent($response, $request);
        assert($rows instanceof \Generator);

        /** @var array{event: string|null, data: string|null} $row */
        foreach ($rows as $row) {
            $data = $row['data'] ?? '';
            if (null === $row['event'] || '' === $data) {
                continue;
            }
            if ('error' === $row['event'] && $turn->isResumed()) {
                throw APIStatusException::from($request, $response, body: json_decode($data, associative: true) ?? $data);
            }

            /** @var Event $event */
            $event = match ($row['event']) {
                'ping' => (object) ['type' => 'ping'],
                'error' => (object) ['type' => 'error', 'body' => json_decode($data) ?? $data],
                default => json_decode($data, flags: JSON_THROW_ON_ERROR),
            };

            yield $event;
        }
    }

    /**
     * @param \Generator<int,Event> $events
     *
     * @return \Generator<int,string>
     */
    private static function encode(\Generator $events): \Generator
    {
        foreach ($events as $event) {
            yield "event: {$event->type}\ndata: ".json_encode('error' === $event->type ? $event->body : $event, ResumedTurn::JSON_FLAGS)."\n\n";
        }
    }

    /**
     * @return Request
     */
    private static function body(RequestInterface $request): \stdClass
    {
        // @phpstan-ignore return.type
        return json_decode((string) $request->getBody());
    }

    private static function rewound(RequestInterface $request): RequestInterface
    {
        $request->getBody()->rewind();

        return $request;
    }

    private static function withoutEncoding(ResponseInterface $response): ResponseInterface
    {
        return $response->withoutHeader('Content-Length')->withoutHeader('Content-Encoding');
    }

    private static function stream(RequestOptions $options, mixed $body): StreamInterface
    {
        assert(null !== $options->streamFactory);
        $stream = $options->streamFactory->createStream(is_string($body) ? $body : json_encode($body, ResumedTurn::JSON_FLAGS));
        $stream->rewind();

        return $stream;
    }
}
