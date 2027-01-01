<?php

declare(strict_types=1);

namespace Anthropic\Lib\Threads;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Messages\BetaContainerParams;
use Anthropic\Beta\Messages\BetaFallbackMessageIterationUsage;
use Anthropic\Beta\Messages\BetaMessage;
use Anthropic\Beta\Messages\BetaRawContentBlockDeltaEvent;
use Anthropic\Beta\Messages\BetaRawContentBlockStartEvent;
use Anthropic\Beta\Messages\BetaRawContentBlockStopEvent;
use Anthropic\Beta\Messages\BetaRawMessageDeltaEvent;
use Anthropic\Beta\Messages\BetaRawMessageStartEvent;
use Anthropic\Beta\Messages\BetaRawMessageStopEvent;
use Anthropic\Beta\Messages\BetaRawMessageStreamEvent;
use Anthropic\Beta\Messages\BetaStopReason;
use Anthropic\Beta\Messages\BetaTextBlock;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Contracts\BaseStream;
use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Exceptions\APIStatusException;
use Anthropic\Core\Implementation\TracedStream;
use Anthropic\Core\Util;
use Anthropic\Lib\Helpers\StainlessHelperHeader;
use Anthropic\Lib\Middleware\BetaAutoResumeMiddleware;
use Anthropic\Lib\Middleware\ResumedTurn;
use Anthropic\Lib\Streaming\MessageAccumulator;
use Anthropic\Lib\Tools\BetaRunnableTool;
use Anthropic\Lib\Tools\BetaToolRunner;
use Anthropic\RequestOptions;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * A conversation that the API keeps between requests, so that each turn sends only the messages
 * that are new. Create one with `$client->beta->messages->thread(...)`. A thread runs one turn at
 * a time.
 *
 * ```php
 * $thread = $client->beta->messages->thread(maxTokens: 1024, model: 'claude-opus-5-6');
 * $reply = $thread->send(['role' => 'user', 'content' => 'Hello']);
 * $reply = $thread->send(['role' => 'user', 'content' => 'And again']);
 * ```
 *
 * With `resumption` enabled, a reply can stop before it is complete. To resume it, call `send()` with no
 * messages. If a runner from `toolRunner()` stopped there, call `toolRunner()` again and run the new one instead.
 * Repeat any `addTools()` and `removeTools()` calls on it.
 * With a {@see BetaAutoResumeMiddleware} on the client, the thread resumes its turns by itself.
 *
 * Objects you pass aren't copied and edits to them can reach later requests, including automatic resumes, so give
 * each user their own thread and objects.
 *
 * If you use a tool runner or might resume by hand, set credentials and MCP servers on the thread, not per call.
 * A resume reuses the parameters and `extraHeaders` of the call that stopped, credentials included, for that request
 * only. Pass per-call values again after any failed call or broken stream, or when you pass a token or disable resumption.
 *
 * Replace each parameter separately, and `extraHeaders` as a whole: pass it to the call that resumes, or set it with
 * `update()`. Giving a runner the thread's own value does not replace it. A resume by hand does not reuse
 * `fallbackCreditToken` or other request options.
 *
 * A tool runner that resumes a turn also runs the turn's earlier tool calls, which are not in the message it yields,
 * even after a `break`. To choose which calls run, finish the turn with `send()` instead, then answer its calls in
 * `messages()` yourself.
 *
 * If `send()` or `sendStream()` fails and `messages()` is longer than before the call, the thread kept your message.
 * Call `send()` with no messages to try again, because sending the message again would repeat it. Otherwise, make the
 * same call again. Either way, pass the call's parameters and request options again.
 *
 * After an automatic resume fails or you leave its stream, trying again starts the call over, so output is billed again
 * and tools can run again. The thread keeps that call's container, and its `system` and `tools` if it created the thread.
 * If the call started that container, use `update()` before you try again to set `container` to `null`, or to just its
 * `skills` if it has any. A token you gave the thread is dropped once you add a message, so pass it again if you repeat
 * a call that had messages.
 *
 * @phpstan-import-type BetaMessageParamVariants from \Anthropic\Beta\Messages\BetaMessageParam
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 * @phpstan-import-type RequestOptionShape from \Anthropic\RequestOptions
 * @phpstan-import-type Event from ResumedTurn
 *
 * @phpstan-type Message array<string, mixed>|BaseModel
 * @phpstan-type Recorded array<string, mixed>|BaseModel|PartialReply
 * @phpstan-type CreateOnly array{fields: array{system: mixed, tools: mixed}, json: array{system: string, tools: string}}
 * @phpstan-type Headers array<string, string|int|list<string|int>|null>
 * @phpstan-type Sent array{params: array<string, mixed>, headers: Headers|null, turnNumber: int}
 * @phpstan-type StreamEvent BetaRawMessageStartEvent|BetaRawMessageDeltaEvent|BetaRawMessageStopEvent|BetaRawContentBlockStartEvent|BetaRawContentBlockDeltaEvent|BetaRawContentBlockStopEvent
 */
final class BetaMessageThread
{
    /** A `continue` rejected with one of these is sent again as a `create`. */
    private const REPLAY_ERROR_CODES = ['thread_not_found', 'thread_already_continued', 'thread_continue_in_flight'];

    /** @var array<string, mixed> every field of create() except `messages` and `thread`, by camelCase name */
    private array $fields;

    private RequestOptions $requestOptions;

    /** @var list<Recorded> the messages that were sent, and each reply as it arrived: a `BetaMessage`, or a `PartialReply` */
    private array $stored = [];

    /** @var list<Recorded> the messages that the next turn sends */
    private array $staged = [];

    private Anchor|Unanchored $next = Unanchored::CREATE;

    /** @var list<Message>|null the messages appended during the turn in progress, or `null` when no turn is in progress */
    private ?array $deferred = null;

    /** How many messages at the end of `$staged` were given to the turn in progress rather than appended. */
    private int $givenToTurn = 0;

    /** @var CreateOnly the `system` and `tools` of the thread that the last request was part of */
    private array $createdWith;

    private ?string $replayedWith = null;

    /** @var array{array<string, mixed>, RequestOptions, RequestOptionShape} */
    private array $turnStart;

    private int $turnNumber = 0;

    private int $cutShortAtTurn = 0;

    /** @var array<string, int> */
    private array $updatedAtTurn = [];

    /** @var Sent */
    private array $sent;

    /** @var \WeakMap<BetaMessage, Sent> */
    private \WeakMap $sentWith;

    private ?ResumedTurn $resumedTurn = null;

    private ?int $storedBeforeStop = null;

    private ?BetaMessage $rewoundTo = null;

    /** @var array<int, array{container: mixed}> */
    private array $containerAtLength = [];

    /**
     * @internal use `$client->beta->messages->thread(...)`
     *
     * @param array<string, mixed> $params the fields of create() by camelCase name, with `messages` as the seed
     * @param RequestOpts|null $requestOptions
     *
     * @throws \InvalidArgumentException if `$params` sets `thread`
     */
    public function __construct(
        private Client $client,
        array $params,
        RequestOptions|array|null $requestOptions = null,
        private UnsupportedRequestBehavior $unsupportedRequestBehavior = UnsupportedRequestBehavior::ERROR,
    ) {
        if (!$client->supportsMessageThreads()) {
            throw new AnthropicException('Message threads are not available on '.$client::class.'.');
        }
        self::rejectThreadParam($params);

        // @phpstan-ignore argument.type
        $this->stage(self::messageList($params['messages'] ?? null));
        unset($params['messages']);

        $this->fields = $params;
        $this->requestOptions = RequestOptions::parse($requestOptions);
        $this->sentWith = new \WeakMap;
    }

    /**
     * @internal
     *
     * @return array<mixed> without the values given to each call, which can hold credentials
     */
    public function __debugInfo(): array
    {
        return array_diff_key(get_object_vars($this), array_flip(['turnStart', 'sent', 'sentWith', 'resumedTurn', 'replayedWith', 'next']));
    }

    /**
     * The whole history: every message that was sent, every reply, and the messages staged for
     * the next turn.
     *
     * @return list<Message>
     */
    public function messages(): array
    {
        return array_map(self::messageParam(...), [...$this->stored, ...$this->staged, ...$this->deferred ?? []]);
    }

    /**
     * The ID of the reply that the next turn continues from, or `null` when the next turn sends
     * the whole history.
     */
    public function previousMessageId(): ?string
    {
        return $this->next instanceof Anchor ? $this->next->previousMessageId : null;
    }

    /**
     * The last reply that the thread recorded, or `null` when the history holds none.
     */
    public function lastMessage(): ?BetaMessage
    {
        return self::replyOf($this->stored[$this->answered() - 1] ?? null);
    }

    /**
     * The thread's request fields, with `messages` set to the whole history, and its
     * unsupported-request behavior.
     *
     * @return array<string, mixed> the named parameters of `$client->beta->messages->thread(...)`, with `unsupportedRequestBehavior` as an `UnsupportedRequestBehavior`
     */
    public function params(): array
    {
        $messages = $this->messages();
        $endsInPartialReply = ($this->stored[count($messages) - 1] ?? null) instanceof PartialReply;
        $fields = $endsInPartialReply && $this->tokenIsForRetry() ? Resumption::withoutToken($this->fields) : $this->fields;

        return [...$fields, 'messages' => $messages, 'unsupportedRequestBehavior' => $this->unsupportedRequestBehavior];
    }

    /**
     * Stages messages for the next turn without sending them. Messages appended while a turn is
     * in progress are staged when the turn ends.
     *
     * @param array<string, mixed>|list<Message>|BetaMessageParamVariants|BetaMessage ...$messages each argument is one message, or a list of messages
     */
    public function append(array|BaseModel ...$messages): void
    {
        $messages = array_merge(...array_map(self::messageList(...), array_values($messages)));
        if (null === $this->deferred) {
            $this->stage($messages);
        } else {
            array_push($this->deferred, ...$messages);
        }
    }

    /**
     * Sends the messages staged with append(), followed by `$messages`, as one turn and returns
     * the reply.
     *
     * @param array<string, mixed>|list<Message>|BaseModel|null $messages one message, or a list of messages
     * @param array<string, mixed> $params Fields of create() by camelCase name, except `messages` and `thread`, for this turn only. A field set to `null` is left out of this turn's request.
     * @param RequestOpts|null $requestOptions request options for this turn only
     *
     * @throws \InvalidArgumentException if `$params` sets `thread`
     * @throws \LogicException if another turn is in progress on this thread, or if the turn would change the `system` or `tools` of the thread that it continues
     * @throws APIException
     */
    public function send(
        array|BaseModel|null $messages = null,
        array $params = [],
        RequestOptions|array|null $requestOptions = null,
    ): BetaMessage {
        $this->startTurn($messages, $params, $requestOptions);

        try {
            // @phpstan-ignore argument.type
            $create = fn (array $arguments) => $this->client->beta->messages->create(...$arguments);
            $reply = $this->resume($this->request($create, $params), $create);
            $this->recordReply($reply);

            return $reply;
        } finally {
            $this->endTurn();
        }
    }

    /**
     * Sends the next turn like send() and returns the events of the reply as they arrive. The
     * turn is in progress until the stream ends or is closed with close().
     *
     * @param array<string, mixed>|list<Message>|BaseModel|null $messages one message, or a list of messages
     * @param array<string, mixed> $params Fields of create() by camelCase name, except `messages` and `thread`, for this turn only. A field set to `null` is left out of this turn's request.
     * @param RequestOpts|null $requestOptions request options for this turn only
     *
     * @return BaseStream<StreamEvent> the raw stream events of the reply
     *
     * @throws \InvalidArgumentException if `$params` sets `thread`
     * @throws \LogicException if another turn is in progress on this thread, or if the turn would change the `system` or `tools` of the thread that it continues
     * @throws APIException
     */
    public function sendStream(
        array|BaseModel|null $messages = null,
        array $params = [],
        RequestOptions|array|null $requestOptions = null,
    ): BaseStream {
        $this->startTurn($messages, $params, $requestOptions);

        try {
            // @phpstan-ignore argument.type
            $create = fn (array $arguments) => $this->client->beta->messages->createStream(...$arguments);
            $events = $this->request($create, $params);
        } catch (\Throwable $e) {
            $this->endTurn();

            throw $e;
        }

        $stream = $this->forward($events, $create);

        // A generator that never ran skips its `finally`, so valid() runs it up to the first event. One that has ended cannot be iterated.
        return new TracedStream($events, $stream->valid() ? $stream : (static fn () => yield from [])());
    }

    /**
     * Changes the thread's request fields and request options for every later turn. `system` and
     * `tools` cannot change once a turn has created the thread.
     *
     * @param array<string, mixed> $params Fields of create() by camelCase name, except `messages` and `thread`. A field set to `null` is removed.
     * @param RequestOpts|null $requestOptions
     *
     * @throws \InvalidArgumentException if `$params` sets `thread`
     */
    public function update(array $params, RequestOptions|array|null $requestOptions = null): void
    {
        self::rejectThreadParam($params);
        $this->fields = self::overlay($this->fields, $params);
        $this->updatedAtTurn = array_fill_keys(array_keys($params + self::optionsArray($requestOptions)), $this->turnNumber) + $this->updatedAtTurn;
        if (array_key_exists('container', $params)) {
            $this->containerAtLength = [];
        }
        $this->requestOptions = RequestOptions::parse($this->requestOptions, $requestOptions);
    }

    /**
     * Returns an independent thread with this thread's history, request fields, request options
     * and unsupported-request behavior. It sends no request.
     */
    public function fork(): self
    {
        $fork = clone $this;
        $fork->deferred = null;
        $fork->stage($this->deferred ?? []);
        $fork->startNewThread();

        return $fork;
    }

    /**
     * Creates a tool runner that runs the tool loop over this thread, with the `BetaRunnableTool`s
     * of `tools`. It sends no request.
     *
     * @param int|null $maxIterations the most turns the runner sends; unlimited when `null`
     */
    public function toolRunner(?int $maxIterations = null): BetaToolRunner
    {
        return BetaToolRunner::overThread($this->client, $this, $maxIterations);
    }

    /**
     * Takes the history from `$messages`. A list that begins with what was sent keeps the thread
     * and stages the rest. Any other list replaces the history, and the next turn starts a new
     * thread with it.
     *
     * @internal
     *
     * @param list<Message> $messages
     */
    public function setMessages(array $messages): void
    {
        $this->assertIdle();
        if ($this->tokenIsForRetry() && $messages === $this->messages()) {
            return;
        }

        $sent = array_map(self::messageParam(...), $this->stored);
        $given = array_slice(array_map(self::messageParam(...), $messages), 0, count($sent));
        if ($given !== $sent && !self::sameJson($given, $sent)) {
            $last = $this->stored[count($given) - 1] ?? null;
            $this->rewoundTo = $last instanceof BetaMessage && Resumption::canContinue($last) && self::sameJson($given, array_slice($sent, 0, count($given))) ? $last : null;
            $this->stored = null === $this->rewoundTo ? [] : array_slice($this->stored, 0, count($given));
            if (isset(Resumption::param($this->fields, $this->rewoundTo)['token'])) {
                $this->fields = self::overlay($this->fields, $this->containerAtLength[count($given)] ?? []);
            }
            $this->startNewThread();
        }

        $this->staged = [];
        $this->stage(array_slice($messages, count($this->stored)));
    }

    /**
     * The thread's request options, as given at creation and changed by update().
     *
     * @internal
     */
    public function requestOptions(): RequestOptions
    {
        return $this->requestOptions;
    }

    /**
     * Throws what send() with no arguments would throw before it sends a request.
     *
     * @internal
     *
     * @throws \LogicException
     */
    public function assertNextTurnCanBeSent(): void
    {
        $this->assertIdle();
        $this->createOnly($this->fields);
    }

    /**
     * Whether the next turn is sent on a thread.
     *
     * @internal
     */
    public function isThreading(): bool
    {
        return Unanchored::UNTHREADED !== $this->next;
    }

    /**
     * @internal
     */
    public function sentToken(): bool
    {
        return Resumption::sendsToken($this->sent['params']);
    }

    /**
     * @internal
     */
    public function replyToContinue(): ?BetaMessage
    {
        $last = count($this->stored) - 1;
        if (($this->stored[$last] ?? null) instanceof PartialReply) {
            --$last;
        }
        $reply = [] === $this->staged ? ($this->stored[$last] ?? null) : null;

        return $reply instanceof BetaMessage ? $reply : null;
    }

    /**
     * @internal
     */
    public function retryResumableTurn(): void
    {
        $tail = $this->stored[count($this->stored) - 1] ?? null;
        if ($tail instanceof PartialReply && $tail->resumptionEnabled) {
            $this->retryPartialTurn();
        }
    }

    /**
     * Sends every later turn without a thread.
     *
     * @internal
     */
    public function stopThreading(): void
    {
        $this->next = Unanchored::UNTHREADED;
    }

    /**
     * Whether the two messages are the same in a request.
     *
     * @internal
     *
     * @param Message $message
     * @param Message $other
     */
    public static function sameMessage(array|BaseModel $message, array|BaseModel $other): bool
    {
        return self::sameJson($message, $other);
    }

    /**
     * Container-bound server tools reject a request that leaves out the container the request
     * before it ran in, so its id is sent on later requests unless the caller named one.
     *
     * @internal
     *
     * @param array<string, mixed> $fields
     *
     * @return array<string, mixed>
     */
    public static function withContainerOf(array $fields, BetaMessage $reply, bool $replace = false): array
    {
        $id = ($reply->container ?? null)?->id;
        if (null === $id) {
            return $fields;
        }

        $container = $fields['container'] ?? null;
        if (null === $container || ($replace && is_string($container))) {
            $fields['container'] = $id;
        } elseif ($container instanceof BetaContainerParams && ($replace || null === $container->id)) {
            $fields['container'] = $container->withID($id);
        } elseif (is_array($container) && ($replace || !isset($container['id']))) {
            $fields['container'] = ['id' => $id] + $container;
        }

        return $fields;
    }

    private function startNewThread(): void
    {
        if ($this->isThreading()) {
            $this->next = Unanchored::CREATE;
        }
    }

    /**
     * @param array<string, mixed> $params
     */
    private static function rejectThreadParam(array $params): void
    {
        if (null !== ($params['thread'] ?? null)) {
            throw new \InvalidArgumentException('`thread` cannot be set on a message thread: the thread sets it for each request itself.');
        }
    }

    private function assertIdle(): void
    {
        if (null !== $this->deferred) {
            throw new \LogicException('Another turn is in progress on this message thread. Wait for it to end, or close() its stream.');
        }
    }

    /**
     * @param array<string, mixed>|list<Message>|BaseModel|null $messages
     * @param array<string, mixed> $params
     * @param RequestOpts|null $requestOptions
     */
    private function startTurn(array|BaseModel|null $messages, array $params, RequestOptions|array|null $requestOptions): void
    {
        $this->assertIdle();
        self::rejectThreadParam($params);

        $appended = count($this->staged);
        $this->stage(self::messageList($messages));
        $this->givenToTurn = count($this->staged) - $appended;
        $this->retryPartialTurn();
        $this->deferred = [];
        $this->turnStart = [$this->fields, $this->requestOptions, self::optionsArray($requestOptions)];
        $this->containerAtLength[count($this->stored)] = ['container' => $this->fields['container'] ?? null];
        ++$this->turnNumber;
        $this->resumedTurn = null;
        $this->storedBeforeStop = null;
    }

    private function endTurn(): void
    {
        if (null !== $this->storedBeforeStop) {
            $this->takeBackStop();
            if (0 === $this->givenToTurn) {
                $this->keepTokenForRetry();
            }
            if ($this->next instanceof Anchor) {
                $this->startNewThread();
            }
        }

        // A reply that is recorded, in whole or in part, empties `$staged`, so this takes messages back only from a turn that left none.
        array_splice($this->staged, count($this->staged) - $this->givenToTurn);

        $deferred = $this->deferred ?? [];
        $this->deferred = null;
        $this->stage($deferred);
    }

    /**
     * When nothing is staged and the history ends with a turn whose stream ended early, stages
     * the messages of that turn again, without the part of the reply that arrived.
     */
    private function retryPartialTurn(): void
    {
        $tail = $this->stored[count($this->stored) - 1] ?? null;
        if ([] !== $this->staged || null === $tail || $tail instanceof BetaMessage) {
            return;
        }

        if ($tail instanceof PartialReply) {
            array_pop($this->stored);
        }
        $this->staged = array_splice($this->stored, $this->answered());
    }

    /**
     * How many of the stored messages were answered: those up to and including the last reply,
     * whole or partial. A stream that ended before any content leaves messages after it.
     */
    private function answered(bool $resuming = false): int
    {
        $answered = count($this->stored);
        while ($resuming && $answered > 0 && $this->stored[$answered - 1] instanceof BetaMessage) {
            --$answered;
        }
        while ($answered > 0 && null === self::replyOf($this->stored[$answered - 1])) {
            --$answered;
        }

        return $answered;
    }

    /**
     * Sends the request of the turn in progress, again for as long as the thread recovers from
     * the API's rejection.
     *
     * @template T
     *
     * @param \Closure(array<string, mixed>): T $send takes the arguments of create()
     * @param array<string, mixed> $params
     *
     * @return T
     */
    private function request(\Closure $send, array $params): mixed
    {
        [$turnFields, $turnOptions, $requestOptions] = $this->turnStart;
        [$params, $givenHeaders] = $this->continued($turnFields, $params, self::givenHeaders($requestOptions, $turnOptions));
        while (true) {
            $arguments = self::overlay($turnFields, $params);
            $this->createdWith = $this->createOnly($arguments);
            $this->sent = ['params' => ['resumption' => $arguments['resumption'] ?? null] + $params, 'headers' => $givenHeaders, 'turnNumber' => $this->turnNumber];
            // A tool runner keeps the `requestOptions` of its params among the fields.
            $fields = array_diff_key($arguments, ['requestOptions' => true, 'resumption' => true]);
            ksort($fields);
            $this->replayedWith = Unanchored::CREATE_AFTER_NOT_FOUND === $this->next ? self::json($fields) : null;

            $arguments['messages'] = array_map(self::messageParam(...), $this->staged);
            if (isset($arguments['tools'])) {
                $arguments['tools'] = self::toolDefinitions($arguments['tools']);
            }
            if ($this->next instanceof Anchor) {
                unset($arguments['system'], $arguments['tools']);
                $arguments['thread'] = ['type' => 'continue', 'previousMessageID' => $this->next->previousMessageId];
            } else {
                $answered = $this->lastMessage() === $this->rewoundTo ? 0 : $this->answered(resuming: [] === $this->staged && Resumption::sendsToken($arguments));
                $arguments['messages'] = [
                    ...array_map(self::sentAgain(...), array_slice($this->stored, 0, $answered)),
                    ...array_map(self::messageParam(...), array_slice($this->stored, $answered)),
                    ...$arguments['messages'],
                ];
            }
            if (Resumption::sendsToken($arguments)) {
                $arguments['messages'] = Resumption::joinLastTurn($arguments['messages']);
            }
            if ($this->isThreading()) {
                $arguments['thread'] ??= ['type' => 'create'];
                $arguments['betas'] = self::withThreadsBeta($arguments['betas'] ?? null);
            }
            $options = RequestOptions::parse($turnOptions, $requestOptions);
            $headers = $options->extraHeaders ?? [];
            $helpers = StainlessHelperHeader::mergedValue($headers, StainlessHelperHeader::MESSAGE_THREAD);
            $arguments['requestOptions'] = $this->withTurnTracking($options->withExtraHeaders([...$givenHeaders ?? $headers, StainlessHelperHeader::HEADER => $helpers]));

            try {
                return $send($arguments);
            } catch (APIStatusException $e) {
                if (!$this->recoversFrom($e, $fields)) {
                    throw $e;
                }
            }
        }
    }

    /**
     * @param array<string, mixed> $fields
     * @param array<string, mixed> $params
     * @param Headers|null $headers
     *
     * @return array{array<string, mixed>, Headers|null}
     */
    private function continued(array $fields, array $params, ?array $headers): array
    {
        $reply = $this->replyToContinue();
        $resumption = Resumption::param(self::overlay($fields, $params), $reply);
        if (null === $reply || null === $resumption) {
            return [$params, $headers];
        }

        $sent = $this->sentWith[$reply];
        $stale = $sent['turnNumber'] === $this->turnNumber
            ? []
            : ['fallbackCreditToken' => true] + array_filter($this->updatedAtTurn, static fn (int $turnNumber) => $turnNumber >= $sent['turnNumber']);
        $id = ($reply->container ?? null)?->id;
        if (null !== $id && in_array(self::json($fields['container'] ?? null), [self::json($id), self::json(['id' => $id])], true)) {
            unset($stale['container']);
        }
        $namesContainer = isset($params['container']) || isset($stale['container']);
        $params = [...array_diff_key($sent['params'], $stale), ...$params];
        $params['container'] = self::withContainerOf(self::overlay($fields, $params), $reply, replace: !$namesContainer)['container'] ?? null;
        $runnerReplacedItsOwn = isset($stale['requestOptions'], $sent['headers'][StainlessHelperHeader::HEADER]);
        $headers ??= isset($stale['extraHeaders']) || $runnerReplacedItsOwn ? null : $sent['headers'];

        return [[...$params, 'resumption' => $resumption], $headers];
    }

    /**
     * @param RequestOptionShape $options
     *
     * @return Headers|null `null` also for a tool runner that only adds its helper tag to the thread's own
     */
    private static function givenHeaders(array $options, RequestOptions $threadOptions): ?array
    {
        $headers = $options['extraHeaders'] ?? [];
        $untagged = static fn (array $headers) => array_diff_key(array_change_key_case($headers), [StainlessHelperHeader::HEADER => true]);
        $onlyTagged = isset($headers[StainlessHelperHeader::HEADER]) && $untagged($headers) === $untagged($threadOptions->extraHeaders ?? []);

        return $onlyTagged || !array_key_exists('extraHeaders', $options) ? null : $headers;
    }

    /**
     * @param RequestOpts $options
     *
     * @return RequestOptionShape
     */
    private static function optionsArray(RequestOptions|array|null $options): array
    {
        return $options instanceof RequestOptions ? $options->toProperties() : $options ?? [];
    }

    private function withTurnTracking(RequestOptions $options): RequestOptions
    {
        $autoResume = BetaAutoResumeMiddleware::find($this->client, $options);
        if (null === $autoResume) {
            return $options;
        }

        $track = function (RequestInterface $request, \Closure $next) use ($autoResume): ResponseInterface {
            if (true !== $this->resumedTurn?->isResumed()) {
                $this->resumedTurn = $autoResume->startTurn($request);
            }
            $response = $next($request);
            assert($response instanceof ResponseInterface);
            $this->resumedTurn->requestID = $response->getHeaderLine('request-id') ?: null;

            return $response;
        };
        $repeatsClientMiddleware = $options->middleware === $this->client->mergedOptions(null)->middleware;

        return $options->withMiddleware([...($repeatsClientMiddleware ? [] : $options->middleware ?? []), $track]);
    }

    /**
     * @param \Closure(array<string, mixed>): BetaMessage $create
     */
    private function resume(BetaMessage $reply, \Closure $create): BetaMessage
    {
        $turn = $this->resumedTurn;
        if (null === $turn || null === Resumption::token($reply)) {
            return $reply;
        }

        while (true) {
            // @phpstan-ignore argument.type
            $turn->join(['content' => $reply->content] + get_object_vars(self::wire($reply->withContent([]))));
            if (!$turn->startResume()) {
                return $turn->isResumed() ? $turn->toMessage() : $reply;
            }

            $reply = $this->resumeFrom($turn->toMessage(), $create);
        }
    }

    /**
     * @template T
     *
     * @param \Closure(array<string, mixed>): T $create
     *
     * @return T
     */
    private function resumeFrom(BetaMessage $stop, \Closure $create): mixed
    {
        $storedBefore = $this->storedBeforeStop ?? count($this->stored);
        $this->recordReply($stop);
        $this->storedBeforeStop = $storedBefore;

        return $this->request($create, ['resumption' => ['type' => 'enabled']]);
    }

    private function takeBackStop(): void
    {
        if (null !== $this->storedBeforeStop) {
            $this->staged = array_slice($this->stored, $this->storedBeforeStop, -1);
            $this->stored = array_slice($this->stored, 0, $this->storedBeforeStop);
            $this->storedBeforeStop = null;
        }
    }

    private function keepTokenForRetry(): void
    {
        [$turnFields] = $this->turnStart;
        if (Resumption::sendsToken($turnFields) && ($this->updatedAtTurn['resumption'] ?? 0) < $this->turnNumber) {
            $this->fields['resumption'] = $turnFields['resumption'];
        }
        $this->cutShortAtTurn = $this->turnNumber;
    }

    private function tokenIsForRetry(): bool
    {
        return ($this->updatedAtTurn['resumption'] ?? 0) < $this->cutShortAtTurn && Resumption::sendsToken($this->fields);
    }

    /**
     * Whether the request should be sent again because the API rejected its thread in a way that
     * the thread has now adjusted for.
     *
     * @param array<string, mixed> $fields the request fields of the turn
     */
    private function recoversFrom(APIStatusException $error, array $fields): bool
    {
        $code = $error->body;
        foreach (['error', 'details', 'error_code'] as $key) {
            $code = is_array($code) ? ($code[$key] ?? null) : null;
        }

        if ($this->next instanceof Anchor && in_array($code, self::REPLAY_ERROR_CODES, true)) {
            $this->next = match (true) {
                'thread_not_found' !== $code => Unanchored::CREATE,
                // The API kept neither the thread nor the one that replaced it, and no change to the request explains that, so it may be unable to store this conversation.
                UnsupportedRequestBehavior::CONTINUE_UNTHREADED === $this->unsupportedRequestBehavior
                && null !== $this->next->replayedWith
                && self::json($fields) === $this->next->replayedWith => Unanchored::UNTHREADED,
                default => Unanchored::CREATE_AFTER_NOT_FOUND,
            };

            return true;
        }

        if (
            Unanchored::UNTHREADED !== $this->next
            && 'thread_unsupported_request' === $code
            && UnsupportedRequestBehavior::CONTINUE_UNTHREADED === $this->unsupportedRequestBehavior
        ) {
            $this->next = Unanchored::UNTHREADED;

            return true;
        }

        return false;
    }

    /**
     * @param array<string, mixed> $fields
     *
     * @return CreateOnly the fields that the API takes from the thread on a `continue`, and each as JSON, so that a later edit of a model object in them shows as a change
     *
     * @throws \LogicException if a request with `$fields` would continue the thread with another `system` or `tools`
     */
    private function createOnly(array $fields): array
    {
        $createOnly = ['system' => $fields['system'] ?? null, 'tools' => $fields['tools'] ?? null];
        $json = array_map(self::json(...), $createOnly);

        // A `continue` leaves these fields out, so the API could not tell that the turn changes one.
        $changed = array_keys(array_diff_assoc($json, $this->next instanceof Anchor ? $this->next->createdWith : $json));
        if ([] !== $changed) {
            throw new \LogicException(
                'Cannot change `'.implode('` and `', $changed).'` on a thread: the server keeps the `system` and `tools` the thread was created with. '
                .'To change them, start a new thread from `$thread->params()`.'
                .(in_array('tools', $changed, true) ? ' To add or remove tools on this thread, send `tool_addition` or `tool_removal` blocks in a `system` message.' : '')
            );
        }

        return ['fields' => $createOnly, 'json' => $json];
    }

    /**
     * Forwards the events of a streamed turn, and records how the turn ended.
     *
     * @param BaseStream<StreamEvent> $events
     * @param \Closure(array<string, mixed>): BaseStream<StreamEvent> $create
     *
     * @return \Generator<int, StreamEvent>
     */
    private function forward(BaseStream $events, \Closure $create): \Generator
    {
        $turn = $this->resumedTurn;
        $shown = $events;
        if (null !== $turn) {
            $shown = self::typed($turn->joinEvents(self::wireEvents($events), function () use (&$events, $create, $turn): \Generator {
                $events = $this->resumeFrom($turn->toMessage(), $create);

                return self::wireEvents($events);
            }));
        }

        $accumulator = MessageAccumulator::forBetaMessages();
        // Parallel blocks can finish in any order. Mirror the accumulator's content slots.
        $finishedBlocks = null;

        try {
            foreach ($shown as $event) {
                $accumulator->accumulate($event);
                if ($event instanceof BetaRawMessageStartEvent) {
                    $finishedBlocks = array_fill(0, count($event->message->content), false);
                } elseif (null !== $finishedBlocks && $event instanceof BetaRawContentBlockStartEvent) {
                    $finishedBlocks[] = false;
                } elseif (null !== $finishedBlocks && $event instanceof BetaRawContentBlockStopEvent) {
                    if ($event['incomplete'] ?? false) {
                        array_splice($finishedBlocks, $event->index, 1);
                    } else {
                        $finishedBlocks[$event->index] = true;
                    }
                } elseif ('message_stop' === $event->type) {
                    $this->recordReply(self::snapshot($accumulator), $turn?->message['id']);
                    $this->endTurn();
                }

                yield $event;
            }
        } finally {
            if (!$accumulator->isComplete()) {
                if (null !== $finishedBlocks) {
                    $this->recordPartialReply(self::snapshot($accumulator), $finishedBlocks);
                }
                $this->endTurn();
            }
            $events->close();
        }
    }

    /**
     * @param iterable<StreamEvent> $events
     *
     * @return \Generator<int, Event>
     */
    private static function wireEvents(iterable $events): \Generator
    {
        foreach ($events as $event) {
            // @phpstan-ignore generator.valueType
            yield self::wire($event);
        }
    }

    /**
     * @param iterable<Event> $events
     *
     * @return \Generator<int, StreamEvent>
     */
    private static function typed(iterable $events): \Generator
    {
        foreach ($events as $event) {
            // @phpstan-ignore generator.valueType
            yield Conversion::coerce(BetaRawMessageStreamEvent::class, Util::keepObjects($event));
        }
    }

    private static function wire(BaseModel $value): \stdClass
    {
        // @phpstan-ignore return.type
        return json_decode(json_encode($value, ResumedTurn::JSON_FLAGS));
    }

    private static function snapshot(MessageAccumulator $accumulator): BetaMessage
    {
        $snapshot = $accumulator->message();
        assert($snapshot instanceof BetaMessage);

        return $snapshot;
    }

    /**
     * A refused turn is not recorded. The API can hold it all the same, and a `continue` cannot
     * remove it, so the next turn starts a new thread.
     *
     * @param string|null $lastID for a resumed stream, whose `$reply` has the ID of the first response
     */
    private function recordReply(BetaMessage $reply, ?string $lastID = null): void
    {
        $this->takeBackStop();
        $this->fields = Resumption::withoutToken($this->fields);
        if (BetaStopReason::REFUSAL->value === $reply->stopReason) {
            $this->startNewThread();

            return;
        }

        $this->stored = [...$this->stored, ...$this->staged, $reply];
        $this->staged = [];
        $this->sentWith[$reply] = $this->sent;
        if ($this->isThreading()) {
            if (!$this->next instanceof Anchor) {
                $this->fields = self::overlay($this->fields, $this->createdWith['fields']);
            }
            $this->next = self::isFromAFallbackModel($reply)
                ? Unanchored::CREATE
                : new Anchor($lastID ?? $reply->id, $this->createdWith['json'], $this->replayedWith);
        }
        $this->fields = self::withContainerOf($this->fields, $reply);
    }

    /**
     * A thread keeps one model, so the API does not store a turn that a model of `fallbacks` wrote.
     */
    private static function isFromAFallbackModel(BetaMessage $reply): bool
    {
        foreach ($reply->usage->iterations ?? [] as $iteration) {
            // By type too: an entry type this SDK version does not model is parsed into another entry's class.
            if ($iteration instanceof BetaFallbackMessageIterationUsage && 'fallback_message' === $iteration['type']) {
                return true;
            }
        }

        return false;
    }

    /**
     * The API holds either the whole reply or none of it, so the next turn starts a new thread. An
     * unfinished block other than text is dropped, because its input or signature is incomplete.
     *
     * @param array<int, bool> $finishedBlocks
     */
    private function recordPartialReply(BetaMessage $snapshot, array $finishedBlocks): void
    {
        $this->takeBackStop();
        $this->keepTokenForRetry();
        $this->startNewThread();
        if (BetaStopReason::REFUSAL->value === $snapshot->stopReason) {
            return;
        }

        $content = [];
        foreach ($snapshot->content as $index => $block) {
            if ($finishedBlocks[$index] || ($block instanceof BetaTextBlock && '' !== $block->text)) {
                $content[] = $block;
            }
        }

        $this->stored = [...$this->stored, ...$this->staged];
        $this->staged = [];
        if ([] !== $content) {
            $resumption = $this->sent['params']['resumption'];
            $resumptionEnabled = null === $resumption ? null !== $this->resumedTurn : 'enabled' === Resumption::field($resumption, 'type');
            $this->stored[] = new PartialReply($snapshot->withContent($content), $resumptionEnabled);
        }
    }

    /**
     * @param list<Message> $messages
     */
    private function stage(array $messages): void
    {
        foreach ($messages as $message) {
            if (!$this->repeatsLastReply($message)) {
                $this->staged[] = self::messageParam($message);
                if ($this->tokenIsForRetry()) {
                    $this->fields = Resumption::withoutToken($this->fields);
                }
            }
        }
    }

    /**
     * @param Message $message
     */
    private function repeatsLastReply(array|BaseModel $message): bool
    {
        $reply = self::replyOf($this->staged[count($this->staged) - 1] ?? $this->stored[count($this->stored) - 1] ?? null);
        if (null === $reply) {
            return false;
        }

        return $message instanceof BetaMessage ? $message->id === $reply->id : self::sameMessage($message, self::messageParam($reply));
    }

    private static function replyOf(mixed $recorded): ?BetaMessage
    {
        if ($recorded instanceof PartialReply) {
            return $recorded->message;
        }

        return $recorded instanceof BetaMessage ? $recorded : null;
    }

    /**
     * @param Recorded $recorded
     *
     * @return Message
     */
    private static function messageParam(array|BaseModel|PartialReply $recorded): array|BaseModel
    {
        if ($recorded instanceof PartialReply) {
            $recorded = $recorded->message;
        }

        return $recorded instanceof BetaMessage ? ['role' => 'assistant', 'content' => $recorded->content] : $recorded;
    }

    /**
     * The cache breakpoints of earlier turns add up over a conversation, and a request that sends
     * them all again can hold more than the API allows.
     *
     * @param Recorded $recorded
     *
     * @return Message the answered message as a request that sends the history again carries it, without its cache breakpoints
     */
    private static function sentAgain(array|BaseModel|PartialReply $recorded): array|BaseModel
    {
        // A reply holds none.
        return $recorded instanceof PartialReply || $recorded instanceof BetaMessage ? self::messageParam($recorded) : self::withoutCacheControl($recorded);
    }

    /**
     * @template K of array-key
     *
     * @param array<K, mixed>|BaseModel $value a message, a content block or a tool
     *
     * @return array<K, mixed>|BaseModel a copy of `$value` without its `cache_control` and that of the content blocks and tools in it
     */
    private static function withoutCacheControl(array|BaseModel $value): array|BaseModel
    {
        $copy = is_array($value) ? $value : clone $value;
        unset($copy['cacheControl'], $copy['cache_control']);

        // Only these keys hold content blocks and tools. Any other value can be free-form JSON, where the key is no breakpoint.
        foreach (['content', 'source', 'tool', 'definition', 'toolReferences', 'tool_references'] as $key) {
            $nested = $copy[$key] ?? null;
            if (is_array($nested) && array_is_list($nested)) {
                $copy[$key] = array_map(static fn (mixed $item) => is_array($item) || $item instanceof BaseModel ? self::withoutCacheControl($item) : $item, $nested);
            } elseif (is_array($nested) || $nested instanceof BaseModel) {
                $copy[$key] = self::withoutCacheControl($nested);
            }
        }

        return $copy;
    }

    /**
     * @param array<string, mixed>|list<Message>|BaseModel|null $messages one message, or a list of messages
     *
     * @return list<Message>
     */
    private static function messageList(array|BaseModel|null $messages): array
    {
        if (null === $messages) {
            return [];
        }

        // @phpstan-ignore return.type
        return is_array($messages) && array_is_list($messages) ? $messages : [$messages];
    }

    /**
     * Compared as arrays, because a caller's copy of a reply has `[]` where the reply has `{}`.
     */
    private static function sameJson(mixed $value, mixed $other): bool
    {
        return json_decode(self::json($value), associative: true, flags: JSON_THROW_ON_ERROR) === json_decode(self::json($other), associative: true, flags: JSON_THROW_ON_ERROR);
    }

    private static function json(mixed $value): string
    {
        return json_encode($value, JSON_THROW_ON_ERROR);
    }

    /**
     * @return list<mixed> `tools` as the API receives them: a `BetaRunnableTool` is sent as its definition
     */
    private static function toolDefinitions(mixed $tools): array
    {
        return array_map(
            static fn (mixed $tool) => $tool instanceof BetaRunnableTool ? $tool->definition : $tool,
            is_array($tools) ? array_values($tools) : [],
        );
    }

    /**
     * @return list<mixed>
     */
    private static function withThreadsBeta(mixed $betas): array
    {
        $betas = is_array($betas) ? array_values($betas) : [];
        $threadsBeta = AnthropicBeta::MESSAGE_THREADS_2026_08_12;

        return in_array($threadsBeta, $betas, true) || in_array($threadsBeta->value, $betas, true) ? $betas : [...$betas, $threadsBeta->value];
    }

    /**
     * @param array<string, mixed> $fields
     * @param array<string, mixed> $overrides a field set to `null` is removed
     *
     * @return array<string, mixed>
     */
    private static function overlay(array $fields, array $overrides): array
    {
        return array_filter([...$fields, ...$overrides], static fn (mixed $value) => null !== $value);
    }
}
