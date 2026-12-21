<?php

declare(strict_types=1);

namespace Anthropic\Bedrock;

use Anthropic\Client;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\APIConnectionException;
use Anthropic\Core\Implementation\DiscoveredHttpClient;
use Anthropic\Core\RequestTransformer;
use Anthropic\Core\Util;
use Anthropic\Middleware;
use Anthropic\RequestOptions;
use Aws\Api\ApiProvider;
use Aws\Api\Parser\EventParsingIterator;
use Aws\Api\Parser\RestJsonParser;
use Aws\Api\Service;
use Aws\Api\StructureShape;
use Aws\Exception\EventStreamDataException;
use GuzzleHttp\Psr7\NoSeekStream;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamFactoryInterface;
use Psr\Http\Message\StreamInterface;

/** @internal */
final class BedrockMiddleware implements Middleware
{
    /**
     * @param \Closure(RequestInterface): RequestInterface $authorize
     */
    public function __construct(
        private StreamFactoryInterface $streamFactory,
        private \Closure $authorize,
    ) {}

    public function handle(RequestInterface $request, \Closure $callNext, ?RequestOptions $options = null): ResponseInterface
    {
        if ('true' === (($options?->qualifiers() ?? [])['bedrock'] ?? null)) {
            return $callNext(($this->authorize)($request));
        }

        $isCountTokens = self::isCountTokens($request);

        $request = $this->rewriteRequest($request, $options);

        return $this->rewriteResponse($callNext(($this->authorize)($request)), $request, $isCountTokens);
    }

    private function rewriteRequest(RequestInterface $request, ?RequestOptions $options): RequestInterface
    {
        $request = $request->withoutHeader('anthropic-version');
        $path = $request->getUri()->getPath();

        $isCountTokens = self::isCountTokens($request);

        if (str_ends_with($path, '/v1/messages') || $isCountTokens) {
            $prefix = substr($path, 0, -strlen($isCountTokens ? '/v1/messages/count_tokens' : '/v1/messages'));

            $r = new RequestTransformer($request, $this->streamFactory);
            if ('' !== ($betas = $r->getHeader('anthropic-beta')) && null === $r->getBodyParam('anthropic_beta')) {
                $r->setBodyParam('anthropic_beta', array_map('trim', explode(',', $betas)));
            }
            if (!$isCountTokens && '' !== ($userProfileID = $r->getHeader('anthropic-user-profile-id')) && null === $r->getBodyParam('user_profile_id')) {
                $r->setBodyParam('user_profile_id', $userProfileID);
            }
            $r->setBodyParamDefault('anthropic_version', Client::ANTHROPIC_API_VERSION)
                ->setHeader('X-Amzn-Bedrock-Accept', 'application/json')
                ->dropHeader('anthropic-beta')
                ->dropHeader('anthropic-user-profile-id')
                ->dropHeader('anthropic-workspace-id')
                ->dropQueryParam('beta')
            ;

            $model = $r->takeBodyParam('model');
            // Some servers drop ";" and what follows it from a segment before routing, so ";x" can be read as "" and "..;x" as "..".
            if (!is_string($model) || '' === $model || str_starts_with($model, ';')) {
                throw new \InvalidArgumentException('Request body must contain a non-empty string `model`.');
            }
            if (in_array(explode(';', $model, 2)[0], ['.', '..'], true)) {
                throw new \InvalidArgumentException(sprintf('The path "%s" has the dot segment "%s", which would send the request to a different URL. A path parameter cannot be "." or "..".', "{$prefix}/model/{$model}", $model));
            }
            $model = str_replace(['%40', '%3A', '%3B'], ['@', ':', ';'], rawurlencode($model));

            if ($isCountTokens) {
                return self::wrapCountTokensBody($r)->setPath("{$prefix}/model/{$model}/count-tokens")->build();
            }

            $action = (bool) $r->takeBodyParam('stream') ? 'invoke-with-response-stream' : 'invoke';

            return $r->setPath("{$prefix}/model/{$model}/{$action}")->build();
        }

        // Only a request of an SDK method has an API call. Any other is sent whatever its path.
        if (null !== $options?->apiCall() && false !== ($i = strpos($path, '/v1/'))) {
            throw new AnthropicException(substr($path, $i).' is not available via Bedrock — use new Anthropic\Client() for this resource.');
        }

        return $request;
    }

    private static function isCountTokens(RequestInterface $request): bool
    {
        return str_ends_with($request->getUri()->getPath(), '/v1/messages/count_tokens');
    }

    private static function wrapCountTokensBody(RequestTransformer $r): RequestTransformer
    {
        // `countTokens` has no `maxTokens`, but Bedrock refuses a count without one, or with one that is not above the thinking budget.
        $thinking = $r->getBodyParam('thinking');
        $budget = $thinking instanceof \stdClass ? $thinking->budget_tokens ?? null : null;
        $r->setBodyParamDefault('max_tokens', is_int($budget) ? max(1024, $budget + 1) : 1024);
        $inner = base64_encode(json_encode($r->getBody(), flags: Util::JSON_ENCODE_FLAGS));

        return $r->replaceBody(['input' => ['invokeModel' => ['body' => $inner]]]);
    }

    private function rewriteResponse(ResponseInterface $response, RequestInterface $request, bool $isCountTokens): ResponseInterface
    {
        if ($response->getStatusCode() >= 300) {
            return $response;
        }

        $contentType = $response->getHeaderLine('Content-Type');

        if (!str_contains($contentType, 'application/vnd.amazon.eventstream')) {
            // Bedrock count-tokens returns {inputTokens: N}; rename to the
            // SDK's snake_case shape so the generated converter applies.
            if ($isCountTokens && str_contains($contentType, 'application/json')) {
                try {
                    $decoded = json_decode((string) $response->getBody(), true);
                } catch (\RuntimeException $exception) {
                    throw DiscoveredHttpClient::readError($response->getBody(), $request, $exception);
                }
                if (is_array($decoded) && array_key_exists('inputTokens', $decoded)) {
                    $decoded = ['input_tokens' => $decoded['inputTokens']] + $decoded;
                    unset($decoded['inputTokens']);
                }

                return $response
                    ->withoutHeader('Content-Length')
                    ->withBody($this->streamFactory->createStream(
                        is_array($decoded) ? json_encode($decoded, flags: Util::JSON_ENCODE_FLAGS) : '{}',
                    ))
                ;
            }

            return $response;
        }

        if (!class_exists(ApiProvider::class)) {
            throw new \RuntimeException('The `aws/aws-sdk-php` package is required to decode Bedrock streaming responses.');
        }

        $service = self::bedrockRuntimeService();
        $shape = $service->getShapeMap()->resolve(['shape' => 'ResponseStream']);

        if (!$shape instanceof StructureShape) {
            throw new \RuntimeException('Unable to resolve Bedrock ResponseStream shape from the AWS SDK.');
        }

        $body = $response->getBody();

        return $response
            ->withHeader('Content-Type', 'text/event-stream')
            ->withoutHeader('Content-Length')
            ->withBody(new GeneratorStream(self::eventStreamToSse($body, $service, $shape, $request), $body))
        ;
    }

    private static function eventStreamToSse(StreamInterface $body, Service $service, StructureShape $shape, RequestInterface $request): \Generator
    {
        $iterator = new EventParsingIterator(
            stream: new NoSeekStream(new ReadFillStream($body)),
            shape: $shape,
            parser: new RestJsonParser($service),
        );

        $read = static function (\Closure $move) use ($body, $request): void {
            try {
                $move();
            } catch (\Throwable $exception) {
                throw DiscoveredHttpClient::readError($body, $request, $exception);
            }
        };

        try {
            // The iterator reads the body as it moves, and only parses what it has read in current().
            for ($read($iterator->rewind(...)); $iterator->valid(); $read($iterator->next(...))) {
                $event = $iterator->current();
                if (!is_array($event)) {
                    continue;
                }
                if (isset($event['initial-response'])) {
                    continue;
                }
                if (!is_array($chunk = $event['chunk'] ?? null)) {
                    throw new \RuntimeException(json_encode($event, flags: Util::JSON_ENCODE_FLAGS));
                }

                $bytes = $chunk['bytes'] ?? null;
                if ($bytes instanceof StreamInterface) {
                    $bytes = $bytes->getContents();
                }
                if (!is_string($bytes)) {
                    continue;
                }

                $payload = Util::decodeJson($bytes);
                $type = is_array($payload) && is_string($payload['type'] ?? null) ? $payload['type'] : '';

                yield "event: {$type}\ndata: {$bytes}\n\n";
            }
        } catch (APIConnectionException $exception) {
            throw $exception;
        } catch (\Throwable $exception) {
            $type = ($exception instanceof EventStreamDataException ? $exception->getAwsErrorCode() : null) ?? 'api_error';
            $error = json_encode(
                ['type' => 'error', 'error' => ['type' => $type, 'message' => $exception->getMessage()]],
                flags: Util::JSON_ENCODE_FLAGS,
            );

            yield "event: error\ndata: {$error}\n\n";
        }
    }

    private static function bedrockRuntimeService(): Service
    {
        static $service = null;

        if (!$service instanceof Service) {
            $provider = ApiProvider::defaultProvider();
            $definition = ApiProvider::resolve($provider, 'api', 'bedrock-runtime', '2023-09-30');
            $service = new Service($definition, $provider);
        }

        return $service;
    }
}

/**
 * One read() returns one generator yield. Psr7\Utils::streamFor(Generator)
 * would wrap in PumpStream, whose read($n) keeps pulling until $n bytes are
 * buffered — with an 8KB consumer that parses dozens of frames from the
 * network before yielding the first.
 *
 * @internal
 */
final class GeneratorStream implements StreamInterface
{
    private bool $primed = false;

    /**
     * @param \Generator<string> $source
     */
    public function __construct(private ?\Generator $source, private StreamInterface $inner) {}

    public function __toString(): string
    {
        return $this->getContents();
    }

    public function read($length): string
    {
        if (null === $this->source) {
            return '';
        }
        if ($this->primed) {
            $this->source->next();
        }
        $this->primed = true;

        return $this->source->valid() ? $this->source->current() : '';
    }

    public function eof(): bool
    {
        return null === $this->source || ($this->primed && !$this->source->valid());
    }

    public function isReadable(): bool
    {
        return true;
    }

    public function close(): void
    {
        $this->source = null;
        $this->inner->close();
    }

    public function detach()
    {
        $this->source = null;

        return $this->inner->detach();
    }

    public function getSize(): ?int
    {
        return null;
    }

    public function tell(): int
    {
        throw new \RuntimeException('Stream is not seekable.');
    }

    public function isSeekable(): bool
    {
        return false;
    }

    public function seek($offset, $whence = SEEK_SET): void
    {
        throw new \RuntimeException('Stream is not seekable.');
    }

    public function rewind(): void
    {
        throw new \RuntimeException('Stream is not seekable.');
    }

    public function isWritable(): bool
    {
        return false;
    }

    public function write($string): int
    {
        throw new \RuntimeException('Stream is not writable.');
    }

    public function getContents(): string
    {
        $out = '';
        while (!$this->eof()) {
            $out .= $this->read(0);
        }

        return $out;
    }

    public function getMetadata($key = null)
    {
        return null === $key ? [] : null;
    }
}

/**
 * AWS's event-stream decoder calls valid() = !$stream->eof() between frames.
 * A network body's eof() goes true as soon as the last byte is read, so the
 * final parsed frame is dropped before it's yielded. This wrapper defers
 * eof() until a read returns empty.
 *
 * @internal
 */
final class ReadFillStream implements StreamInterface
{
    private bool $drained = false;

    public function __construct(private StreamInterface $stream) {}

    public function __toString(): string
    {
        return $this->getContents();
    }

    public function read($length): string
    {
        $buf = '';
        while (strlen($buf) < $length && !$this->stream->eof()) {
            $chunk = $this->stream->read($length - strlen($buf));
            if ('' === $chunk) {
                break;
            }
            $buf .= $chunk;
        }

        if ('' === $buf) {
            $this->drained = true;
        }

        return $buf;
    }

    public function eof(): bool
    {
        return $this->drained;
    }

    public function close(): void
    {
        $this->stream->close();
    }

    public function detach()
    {
        return $this->stream->detach();
    }

    public function getSize(): ?int
    {
        return $this->stream->getSize();
    }

    public function tell(): int
    {
        return $this->stream->tell();
    }

    public function isSeekable(): bool
    {
        return $this->stream->isSeekable();
    }

    public function seek($offset, $whence = SEEK_SET): void
    {
        $this->stream->seek($offset, $whence);
    }

    public function rewind(): void
    {
        $this->stream->rewind();
    }

    public function isWritable(): bool
    {
        return false;
    }

    public function write($string): int
    {
        throw new \RuntimeException('Stream is not writable.');
    }

    public function isReadable(): bool
    {
        return true;
    }

    public function getContents(): string
    {
        $out = '';
        while (!$this->eof()) {
            $out .= $this->read(8192);
        }

        return $out;
    }

    public function getMetadata($key = null)
    {
        return $this->stream->getMetadata($key);
    }
}
