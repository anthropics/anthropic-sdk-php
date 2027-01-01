<?php

declare(strict_types=1);

namespace Anthropic\Lib\Middleware;

use Anthropic\Beta\Messages\BetaMessage;
use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\APIConnectionException;
use Anthropic\Core\Util;
use Anthropic\Lib\Streaming\MessageAccumulator;
use Psr\Http\Message\RequestInterface;

/**
 * JSON objects are `\stdClass`, so that an empty one goes back to the API as `{}`, not `[]`.
 *
 * @internal
 *
 * @phpstan-type Container \stdClass&object{id: string}
 * @phpstan-type Message array{
 *   id: string,
 *   content: list<mixed>,
 *   model: string,
 *   stop_reason: string,
 *   usage: \stdClass|array<string,mixed>,
 *   container?: Container|null,
 *   stop_details?: object{resumption?: object{type: string, token: string}|null}|null,
 * }
 * @phpstan-type Request \stdClass&object{
 *   messages: list<\stdClass&object{role: string, content?: string|list<object{type: string}>}>,
 *   container?: \stdClass|string|null,
 *   resumption?: object{type: string}|null,
 *   stream?: bool,
 *   thread?: \stdClass|null,
 * }
 * @phpstan-type Event \stdClass&object{
 *   type: string,
 *   message?: object{content: list<\stdClass>, stop_reason: string|null},
 *   index?: int,
 *   content_block?: \stdClass,
 *   delta?: \stdClass,
 *   incomplete?: bool,
 *   replayed?: bool,
 * }
 */
final class ResumedTurn
{
    public const JSON_FLAGS = Util::JSON_ENCODE_FLAGS | JSON_PRESERVE_ZERO_FRACTION;

    /** @var Message */
    public array $message;

    public ?string $requestID = null;

    /** @var list<mixed> */
    private array $content = [];

    /** @var Container|null */
    private ?\stdClass $container = null;

    /** @var array<string,array<string,mixed>> */
    private array $usageByModel = [];

    /** @var list<mixed> */
    private array $iterations = [];

    /** @var array<string,int> */
    private array $resumesTaken = [];

    private string $token = '';

    /**
     * @param (\Closure(BetaAutoResumeContext): bool)|null $shouldResume
     */
    public function __construct(
        private readonly RequestInterface $request,
        private readonly ?int $maxResumes,
        private readonly ?\Closure $shouldResume,
    ) {}

    public function isResumed(): bool
    {
        return array_sum($this->resumesTaken) > 0;
    }

    /**
     * @param Message $message
     */
    public function join(array $message): void
    {
        $this->content = [...$this->content, ...$message['content']];
        $this->container = $message['container'] ?? $this->container;

        /** @var array{iterations?: list<mixed>|null, ...<string,mixed>} $usage */
        $usage = (array) $message['usage'];
        $model = $message['model'];
        $iterations = $usage['iterations'] ?? [];
        unset($usage['iterations']);
        $servedBy = $model;
        $named = [];
        foreach (array_reverse($iterations ?: [['type' => 'message'] + $usage]) as $iteration) {
            $iteration = (array) $iteration;
            if (in_array($iteration['type'], ['message', 'fallback_message'], true)) {
                $servedBy = $iteration['model'] ??= $servedBy;
            }
            array_unshift($named, $iteration);
        }
        array_push($this->iterations, ...$named);
        // Models have different prices, so their counts are never summed together.
        $this->usageByModel[$model] = self::addCounts($this->usageByModel[$model] ?? [], $usage);

        $this->message = [
            ...$message,
            'content' => $this->content,
            'container' => $this->container,
            'usage' => [...$this->usageByModel[$model], 'iterations' => $this->iterations],
        ];
    }

    public function toMessage(): BetaMessage
    {
        $message = Conversion::coerce(BetaMessage::class, Util::keepObjects($this->message));
        assert($message instanceof BetaMessage);

        return $message;
    }

    public function startResume(): bool
    {
        $resumption = $this->message['stop_details']->resumption ?? null;
        if ('available' !== $resumption?->type || (null !== $this->maxResumes && array_sum($this->resumesTaken) >= $this->maxResumes)) {
            return false;
        }

        $this->token = $resumption->token;
        $stopReason = $this->message['stop_reason'];
        $this->resumesTaken[$stopReason] ??= 0;
        if (null !== $this->shouldResume && !($this->shouldResume)(new BetaAutoResumeContext($this->toMessage(), $this->request, $this->requestID, $this->resumesTaken))) {
            return false;
        }

        ++$this->resumesTaken[$stopReason];

        return true;
    }

    /**
     * @param Request $body
     */
    public function continueFrom(\stdClass $body): \stdClass
    {
        $body->resumption = ['type' => 'enabled', 'token' => $this->token];

        if ([] !== $this->content) {
            if ('assistant' !== $body->messages[count($body->messages) - 1]->role) {
                $body->messages[] = (object) ['role' => 'assistant', 'content' => []];
            }
            $last = $body->messages[count($body->messages) - 1];
            $given = $last->content ?? [];
            if (is_string($given)) {
                $given = '' === $given ? [] : [['type' => 'text', 'text' => $given]];
            }
            $last->content = [...$given, ...$this->content];
        }

        if (null !== $this->container) {
            $body->container = ($body->container ?? null) instanceof \stdClass
                ? (object) [...(array) $body->container, 'id' => $this->container->id]
                : $this->container->id;
        }

        return $body;
    }

    /**
     * The stop of a block that was cut off is held back, because the next response can continue the block.
     *
     * @param iterable<Event> $events
     * @param \Closure(): iterable<Event> $resume
     *
     * @return \Generator<int,Event>
     */
    public function joinEvents(
        iterable $events,
        #[\SensitiveParameter]
        \Closure $resume,
    ): \Generator {
        $heldStop = null;

        while (true) {
            $indexOffset = count($this->content);
            $accumulator = MessageAccumulator::forBetaMessages();
            $ending = [];
            $resumedStop = $heldStop;

            foreach (self::accumulated($events ?? $resume(), $accumulator) as $event) {
                if ('message_delta' === $event->type || 'message_stop' === $event->type) {
                    $ending[] = $event;

                    continue;
                }
                if ('message_start' === $event->type && $this->isResumed()) {
                    $message = $event->message ?? null;
                    // A tool call made by code execution can arrive whole in this event.
                    if (isset($message->stop_reason)) {
                        foreach ($message->content as $index => $block) {
                            yield (object) ['type' => 'content_block_start', 'index' => $indexOffset + $index, 'content_block' => $block];

                            yield (object) ['type' => 'content_block_stop', 'index' => $indexOffset + $index, 'incomplete' => false];
                        }
                        $stop = array_intersect_key((array) $message, array_flip(['stop_reason', 'stop_sequence', 'stop_details']));
                        $ending[] = (object) ['type' => 'message_delta', 'delta' => (object) $stop];
                    }

                    continue;
                }
                if (isset($event->index)) {
                    $event->index += $indexOffset;
                }

                if (null !== $heldStop) {
                    if (isset($event->content_block) && ($heldStop !== $resumedStop || 'fallback' === $event->content_block->type)) {
                        yield $heldStop;
                        $heldStop = null;
                    } elseif ('content_block_start' === $event->type || ($event->replayed ?? false)) {
                        continue;
                    }
                }

                if ('content_block_stop' === $event->type) {
                    $heldStop = ($event->incomplete ?? false) ? $event : null;
                    if (null !== $heldStop) {
                        continue;
                    }
                }

                yield $event;
            }

            if (!$accumulator->isComplete()) {
                break;
            }
            // @phpstan-ignore argument.type
            $this->join($accumulator->wireMessage());
            if (!$this->startResume()) {
                if ($this->isResumed()) {
                    self::forwardStartMetadata($ending, $accumulator->wireMessage());
                }

                break;
            }
            $events = null;
        }

        if (null !== $heldStop && ($heldStop !== $resumedStop || $accumulator->isComplete())) {
            yield $heldStop;
        }
        foreach ($ending as $event) {
            if (isset($event->delta) && $this->isResumed() && $accumulator->isComplete()) {
                $event->delta->container = $this->container;
                $event->usage = $this->message['usage'];
            }

            yield $event;
        }
    }

    /**
     * The resumed message_start is hidden. Forward its metadata on the final delta
     * unless the server supplied a replacement, including an empty list.
     *
     * @param list<Event> $ending
     * @param array<string,mixed> $message
     */
    private static function forwardStartMetadata(array $ending, array $message): void
    {
        foreach (array_reverse($ending) as $event) {
            if ('message_delta' !== $event->type) {
                continue;
            }
            if (isset($message['input_transformations'])) {
                $event->input_transformations ??= $message['input_transformations'];
            }
            if (isset($message['context_management'])) {
                $event->context_management ??= $message['context_management'];
            }

            return;
        }
    }

    /**
     * @param iterable<Event> $events
     *
     * @return \Generator<int,Event>
     */
    private static function accumulated(iterable $events, MessageAccumulator $accumulator): \Generator
    {
        try {
            foreach ($events as $event) {
                $accumulator->accumulate($event);

                yield $event;
            }
        } catch (APIConnectionException $e) {
            if (!$accumulator->isComplete()) {
                throw $e;
            }
        }
    }

    /**
     * @param array<string,mixed> $total
     * @param array<string,mixed> $usage
     *
     * @return array<string,mixed>
     */
    private static function addCounts(array $total, array $usage): array
    {
        foreach ($usage as $key => $value) {
            if ($value instanceof \stdClass) {
                // @phpstan-ignore argument.type, argument.type
                $total[$key] = (object) self::addCounts((array) ($total[$key] ?? []), (array) $value);
            } elseif (is_int($value)) {
                // @phpstan-ignore binaryOp.invalid
                $total[$key] = ($total[$key] ?? 0) + $value;
            } else {
                $total[$key] = $value ?? $total[$key] ?? null;
            }
        }

        return $total;
    }
}
