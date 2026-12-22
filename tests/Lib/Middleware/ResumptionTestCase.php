<?php

declare(strict_types=1);

namespace Tests\Lib\Middleware;

use Anthropic\Beta\Messages\BetaMessage;
use Anthropic\Beta\Messages\BetaRawContentBlockDeltaEvent;
use Anthropic\Beta\Messages\BetaTextDelta;
use Anthropic\Client;
use Anthropic\Core\Util;
use Anthropic\Lib\Middleware\BetaAutoResumeMiddleware;
use Anthropic\Lib\Streaming\MessageAccumulator;
use Anthropic\RequestOptions;
use Http\Discovery\Psr17FactoryDiscovery;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * @internal
 *
 * @phpstan-import-type MiddlewareItem from RequestOptions
 *
 * @phpstan-type Block array<string,mixed>
 * @phpstan-type Event array<string,mixed>
 * @phpstan-type Reply array{stop: array<string,mixed>, blocks: list<Block>, cut: int|null, replayed: int, container: array<string,mixed>|null}
 */
abstract class ResumptionTestCase extends TestCase implements ClientInterface
{
    protected const USER = ['role' => 'user', 'content' => 'hi'];

    protected const BETA = 'resumption-2026-10-08';

    protected const A = ['type' => 'tool_use', 'id' => 'a', 'input' => ['path' => 'one'], 'name' => 'read'];

    protected const B = ['type' => 'tool_use', 'id' => 'b', 'input' => ['path' => 'two-two'], 'name' => 'read'];

    protected const LONG = ['type' => 'text', 'text' => 'Take three steps.'];

    protected const SEARCH = ['type' => 'server_tool_use', 'id' => 'srvtoolu_1', 'name' => 'web_search', 'input' => ['query' => 'q']];

    protected const CONTAINER = ['id' => 'c1', 'expires_at' => '2026-01-01T00:00:00Z', 'skills' => null];

    /** @var list<RequestInterface> */
    protected array $requests = [];

    protected string $shownText = '';

    /** @var list<\Exception|Reply|ResponseInterface> */
    private array $script = [];

    /**
     * @return iterable<string,array{bool}>
     */
    public static function modes(): iterable
    {
        yield 'create' => [false];

        yield 'stream' => [true];
    }

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        $this->requests[] = $request;
        $json = $request->getBody()->getContents();
        $n = count($this->requests);
        $step = array_shift($this->script) ?? throw new \LogicException("Request {$n} has no scripted response");
        if ($step instanceof \Exception) {
            throw $step;
        }
        if ($step instanceof ResponseInterface) {
            return $step;
        }

        $body = self::decode($json);
        $response = isset($body['stream']) ? self::sse(self::eventsOf($n, $step)) : self::response(200, self::json(self::messageOf($n, $step)));

        return $response->withHeader('request-id', "r{$n}");
    }

    /**
     * @param \Exception|Reply|ResponseInterface ...$steps
     */
    protected function script(array|\Exception|ResponseInterface ...$steps): void
    {
        $this->requests = [];
        $this->script = array_values($steps);
    }

    /**
     * @param list<MiddlewareItem> $middleware
     */
    protected function client(array $middleware, int $maxRetries = 2): Client
    {
        return new Client(apiKey: 'k', requestOptions: [
            'transporter' => $this,
            'middleware' => $middleware,
            'maxRetries' => $maxRetries,
            'initialRetryDelay' => 0.001,
        ]);
    }

    /**
     * @param list<MiddlewareItem>|null $middleware
     * @param array<string,mixed> $params
     */
    protected function call(bool $stream, ?array $middleware = null, array $params = [], int $maxRetries = 2): BetaMessage
    {
        $messages = $this->client($middleware ?? [new BetaAutoResumeMiddleware(maxResumes: 3)], $maxRetries)->beta->messages;
        $params += ['maxTokens' => 8000, 'messages' => [self::USER], 'model' => 'm'];

        // @phpstan-ignore argument.type, argument.type
        return $stream ? $this->accumulate($messages->createStream(...$params)) : $messages->create(...$params);
    }

    /**
     * @param iterable<object> $events
     */
    protected function accumulate(iterable $events): BetaMessage
    {
        $accumulator = MessageAccumulator::forBetaMessages();
        foreach ($events as $event) {
            $accumulator->accumulate($event);
            if ($event instanceof BetaRawContentBlockDeltaEvent && $event->delta instanceof BetaTextDelta) {
                $this->shownText .= $event->delta->text;
            }
        }
        $message = $accumulator->message();
        $this->assertInstanceOf(BetaMessage::class, $message);

        return $message;
    }

    /**
     * @return list<array<string,mixed>>
     */
    protected function bodies(): array
    {
        return array_map(static fn (RequestInterface $request) => self::decode((string) $request->getBody()), $this->requests);
    }

    /**
     * @return list<string>
     */
    protected function headers(string $name): array
    {
        return array_map(static fn (RequestInterface $request) => $request->getHeaderLine($name), $this->requests);
    }

    /**
     * @return list<array{mixed,mixed}> the token of each request but the first, and its messages but the first
     */
    protected function resumes(): array
    {
        return array_map(
            // @phpstan-ignore argument.type
            static fn (array $body) => [Util::dig($body['resumption'] ?? null, 'token'), array_slice($body['messages'], 1)],
            array_slice($this->bodies(), 1),
        );
    }

    /**
     * @param list<Block> $blocks
     * @param array<string,mixed>|null $container
     *
     * @return Reply a reply whose last block is cut after `$cut` characters, and whose first `$replayed` characters are marked as replayed
     */
    protected static function reply(string $stop, array $blocks, ?string $token = null, ?int $cut = null, int $replayed = 0, ?array $container = null): array
    {
        $details = ['type' => $stop];
        if (in_array($stop, ['max_tokens', 'server_timeout', 'pause_turn'], true)) {
            $details['resumption'] = null === $token ? ['type' => 'unavailable'] : ['type' => 'available', 'token' => $token];
        }

        return [
            'stop' => ['stop_reason' => $stop, 'stop_sequence' => null, 'stop_details' => $details],
            'blocks' => $blocks,
            'cut' => $cut,
            'replayed' => $replayed,
            'container' => $container,
        ];
    }

    /**
     * @param list<Block>|null $blocks
     *
     * @return Reply
     */
    protected static function timeout(?string $token, ?array $blocks = null, ?int $cut = null): array
    {
        return self::reply('server_timeout', $blocks ?? [self::text('a')], $token, $cut);
    }

    /**
     * @param list<Block>|null $blocks
     *
     * @return Reply
     */
    protected static function done(?array $blocks = null, int $replayed = 0): array
    {
        return self::reply('end_turn', $blocks ?? [self::text('end')], replayed: $replayed);
    }

    /**
     * @return Block
     */
    protected static function text(string $text): array
    {
        return ['type' => 'text', 'text' => $text];
    }

    /**
     * @param Block ...$blocks
     *
     * @return array{role: string, content: list<Block>}
     */
    protected static function assistant(array ...$blocks): array
    {
        return ['role' => 'assistant', 'content' => array_values($blocks)];
    }

    /**
     * @param Reply $reply
     *
     * @return array<string,mixed>
     */
    protected static function messageOf(int $n, array $reply): array
    {
        $content = $reply['blocks'];
        $incomplete = [];
        if (null !== $reply['cut']) {
            $block = array_pop($content) ?? [];
            $type = $block['type'];
            assert(is_string($type));
            $incomplete[] = ['type' => "incomplete_{$type}", self::deltaField($block) => substr(self::streamed($block), 0, $reply['cut'])]
                + (isset($block['id']) ? ['tool_use_id' => $block['id']] : [])
                + array_diff_key($block, ['id' => true, 'input' => true, 'signature' => true]);
        }

        return [
            ...self::envelope($n),
            ...$reply['stop'],
            'content' => $content,
            'incomplete_content' => $incomplete,
            'container' => $reply['container'],
            'usage' => ['input_tokens' => 10, 'output_tokens' => 5],
        ];
    }

    /**
     * @param Reply $reply
     *
     * @return list<Event>
     */
    protected static function eventsOf(int $n, array $reply): array
    {
        $events = [['type' => 'message_start', 'message' => self::envelope($n)]];
        foreach ($reply['blocks'] as $index => $block) {
            $isCut = null !== $reply['cut'] && $index === count($reply['blocks']) - 1;
            $value = substr(self::streamed($block), 0, $isCut ? $reply['cut'] : null);
            $split = 0 === $index ? $reply['replayed'] : 0;
            array_push($events, ...self::blockEventsOf($index, $block, [[substr($value, 0, $split), true], [substr($value, $split), false]], $isCut));
        }

        return [
            ...$events,
            ['type' => 'message_delta', 'delta' => [...$reply['stop'], 'container' => $reply['container']], 'usage' => ['output_tokens' => 5]],
            ['type' => 'message_stop'],
        ];
    }

    /**
     * @param Block $block
     * @param list<array{string,bool}> $parts
     *
     * @return list<Event>
     */
    protected static function blockEventsOf(int $index, array $block, array $parts, bool $incomplete = false): array
    {
        $field = self::deltaField($block);
        $start = $block;
        foreach (['input' => new \stdClass, 'signature' => '', $field => ''] as $key => $empty) {
            if (isset($block[$key])) {
                $start[$key] = $empty;
            }
        }
        $events = [['type' => 'content_block_start', 'index' => $index, 'content_block' => $start]];
        foreach ($parts as [$part, $replayed]) {
            foreach ('' === $part ? [] : str_split($part, 4) as $chunk) {
                $delta = ['type' => isset($block['input']) ? 'input_json_delta' : "{$field}_delta", $field => $chunk];
                $events[] = ['type' => 'content_block_delta', 'index' => $index, 'replayed' => $replayed, 'delta' => $delta];
            }
        }
        if (isset($block['signature']) && !$incomplete) {
            $delta = ['type' => 'signature_delta', 'signature' => $block['signature']];
            $events[] = ['type' => 'content_block_delta', 'index' => $index, 'replayed' => false, 'delta' => $delta];
        }

        return [...$events, ['type' => 'content_block_stop', 'index' => $index, 'incomplete' => $incomplete]];
    }

    protected static function error(int $status): ResponseInterface
    {
        return self::response($status, self::json(['type' => 'error', 'error' => ['type' => 'api_error', 'message' => 'x']]));
    }

    protected static function response(int $status, string $body, string $contentType = 'application/json'): ResponseInterface
    {
        return Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse($status)
            ->withHeader('Content-Type', $contentType)
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream($body))
        ;
    }

    /**
     * @param list<Event> $events
     */
    protected static function sse(array $events): ResponseInterface
    {
        $frames = array_map(static fn (array $event) => 'event: '.Util::strVal($event['type'])."\ndata: ".self::json($event)."\n\n", $events);

        return self::response(200, implode('', $frames), 'text/event-stream');
    }

    /**
     * @return list<array<string,mixed>>
     */
    protected static function dump(mixed $blocks): array
    {
        // @phpstan-ignore return.type, argument.type
        return array_map(static fn (array $block) => array_filter($block, static fn (mixed $value) => null !== $value), self::decode(self::json($blocks)));
    }

    protected static function json(mixed $value): string
    {
        return json_encode($value, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION);
    }

    /**
     * @return array<string,mixed>
     */
    private static function decode(string $json): array
    {
        // @phpstan-ignore return.type
        return json_decode($json, associative: true, flags: JSON_THROW_ON_ERROR);
    }

    /**
     * @return array<string,mixed>
     */
    private static function envelope(int $n): array
    {
        return [
            'id' => "m{$n}",
            'type' => 'message',
            'role' => 'assistant',
            'model' => 'm',
            'content' => [],
            'incomplete_content' => [],
            'stop_reason' => null,
            'stop_sequence' => null,
            'stop_details' => null,
            'usage' => ['input_tokens' => 10, 'output_tokens' => 1],
        ];
    }

    /**
     * @param Block $block
     */
    private static function deltaField(array $block): string
    {
        return isset($block['input']) ? 'partial_json' : Util::strVal($block['type']);
    }

    /**
     * @param Block $block
     */
    private static function streamed(array $block): string
    {
        return isset($block['input']) ? self::json($block['input']) : Util::strVal($block[self::deltaField($block)] ?? '');
    }
}
