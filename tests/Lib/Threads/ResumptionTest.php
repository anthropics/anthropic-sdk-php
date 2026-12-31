<?php

declare(strict_types=1);

namespace Tests\Lib\Threads;

use Anthropic\Beta\Messages\BetaMessage;
use Anthropic\Beta\Messages\BetaRawContentBlockDeltaEvent;
use Anthropic\Beta\Messages\BetaTextDelta;
use Anthropic\Core\Exceptions\APIConnectionException;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Exceptions\AuthenticationException;
use Anthropic\Lib\Concerns\StructuredOutputModelTrait;
use Anthropic\Lib\Contracts\StructuredOutputModel;
use Anthropic\Lib\Middleware\BetaAutoResumeMiddleware;
use Anthropic\Lib\Threads\BetaMessageThread;
use Anthropic\Lib\Threads\UnsupportedRequestBehavior;
use Anthropic\Lib\Tools\BetaRunnableTool;
use Anthropic\Lib\Tools\BetaToolRunner;
use Anthropic\Services\Beta\MessagesService;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Tests\Lib\Middleware\ResumptionTestCase;

/**
 * @internal
 */
#[CoversNothing]
final class ResumptionTest extends ResumptionTestCase
{
    private const BY_HAND = ['betas' => [self::BETA], 'resumption' => ['type' => 'enabled']];

    /** @var list<mixed> */
    private array $ran = [];

    #[Test]
    #[DataProvider('modes')]
    public function testEmptySendGoesOnFromTheLimit(bool $stream): void
    {
        $this->script(self::timeout('T1'), self::timeout('T2', [self::text('b')]), self::done());
        $thread = $this->thread([new BetaAutoResumeMiddleware(maxResumes: 1)]);

        $reply = $this->send($stream, $thread, self::USER);
        $thread->append($reply);
        $this->send($stream, $thread);

        $this->assertSame([self::text('a'), self::text('b')], self::dump($reply->content));
        $this->assertSame([['T1', []], ['T2', []]], $this->resumes());
        // @phpstan-ignore offsetAccess.nonOffsetAccessible
        $this->assertSame([null, 'm1', 'm2'], array_map(static fn (array $body) => $body['thread']['previous_message_id'] ?? null, $this->bodies()));
    }

    #[Test]
    #[DataProvider('modes')]
    public function testCallStartsOverAfterAFailedResume(bool $stream): void
    {
        $this->script(self::reply('server_timeout', [self::A, self::B], token: 'T1', cut: 5, container: self::CONTAINER), self::error(401), self::done());
        $thread = $this->thread([new BetaAutoResumeMiddleware(maxResumes: 3)]);

        try {
            $this->send($stream, $thread, self::USER, ['system' => 'A']);
            $this->fail('Expected an AuthenticationException');
        } catch (AuthenticationException) {
        }
        $this->assertCount($stream ? 2 : 0, $thread->messages());
        $this->send($stream, $thread, $stream ? null : self::USER);

        $this->assertEquals([...$this->bodies()[0], 'container' => 'c1'], $this->bodies()[2]);
    }

    #[Test]
    #[DataProvider('modes')]
    public function testCallersTokenGoesOnlyWithItsMessagesAfterAFailedResume(bool $stream): void
    {
        $this->script(self::timeout('T1'), self::error(401), self::done(), self::done());
        $thread = $this->thread([new BetaAutoResumeMiddleware(maxResumes: 3)]);
        $thread->append(self::USER);
        $thread->update(['resumption' => ['type' => 'enabled', 'token' => 'T0']]);

        try {
            $this->send($stream, $thread);
            $this->fail('Expected an AuthenticationException');
        } catch (AuthenticationException) {
        }
        $params = $thread->params();
        $thread->fork()->send(self::USER);
        $runner = $thread->toolRunner();
        $runner->setMessagesParams(static fn (array $params) => $params);
        $runner->runUntilDone();

        $this->assertSame(['T1', null, 'T0'], array_column($this->resumes(), 0));
        $this->assertSame($stream ? ['type' => 'enabled'] : ['type' => 'enabled', 'token' => 'T0'], $params['resumption']);
    }

    #[Test]
    public function testDroppedResumeKeepsPartialTextAndUsageWithoutAdvancingTheThread(): void
    {
        $events = self::eventsOf(2, self::timeout('T2', [self::LONG], cut: 4));
        array_pop($events);
        $this->script(self::timeout('T1'), self::sse($events)->withHeader('Content-Length', '99999'));
        $thread = $this->thread([new BetaAutoResumeMiddleware(maxResumes: 3)]);

        try {
            $this->send(true, $thread, self::USER);
            $this->fail('Expected a connection error');
        } catch (APIConnectionException) {
        }

        $this->assertNull($thread->previousMessageId());
        $this->assertSame('aTake', $this->shownText);
        $this->assertEquals([self::USER, self::assistant(self::text('a'), self::text('Take'))], self::dump($thread->messages()));
        $this->assertSame(10, $thread->lastMessage()?->usage->outputTokens);
    }

    #[Test]
    #[DataProvider('failedStreams')]
    public function testToolChangeAfterAFailedStreamGoesWithoutThePartialReply(ResponseInterface ...$responses): void
    {
        $this->script(...$responses);
        $thread = $this->thread([new BetaAutoResumeMiddleware(maxResumes: 3)]);

        try {
            $this->send(true, $thread, self::USER);
            $this->fail('Expected an APIException');
        } catch (APIException) {
        }
        $this->script(self::done());
        $runner = $thread->toolRunner();
        $runner->addTools(['type' => 'web_search_20250305', 'name' => 'web_search']);
        $runner->runUntilDone();

        $this->assertSame(['user', 'system'], array_column(self::dump($this->bodies()[0]['messages']), 'role'));
    }

    /**
     * @return iterable<string,list<ResponseInterface>>
     */
    public static function failedStreams(): iterable
    {
        $events = self::eventsOf(1, self::timeout('T1'));

        yield 'in a resume' => [self::sse($events), self::error(401)];

        yield 'before a resume' => [self::sse([...array_slice($events, 0, -2), ['type' => 'error']])];
    }

    #[Test]
    public function testCallStartsOverAfterAResumeIsCutInsideAnEvent(): void
    {
        $this->script(self::timeout('T1'), self::response(200, "event: message_start\ndata: {", 'text/event-stream'), self::done());
        $thread = $this->thread([new BetaAutoResumeMiddleware(maxResumes: 3)]);

        try {
            $this->send(true, $thread, self::USER);
        } catch (\JsonException) {
        }
        $thread->send();

        $this->assertSame(['T1', null], array_column($this->resumes(), 0));
    }

    #[Test]
    public function testToolRunnerDoesNotRestoreThePartialReplyOfAFailedResume(): void
    {
        $this->script(self::timeout('T1'), self::error(401), self::done());
        $thread = $this->thread([new BetaAutoResumeMiddleware(maxResumes: 3)]);

        try {
            $this->send(true, $thread, self::USER);
            $this->fail('Expected an AuthenticationException');
        } catch (AuthenticationException) {
        }
        $runner = $thread->toolRunner(maxIterations: 1);
        foreach ($runner as $message) {
            $runner->pushMessages($message);
        }

        $this->assertEquals([self::USER, self::assistant(self::text('end'))], self::dump($thread->messages()));
    }

    #[Test]
    public function testStreamLeftInAResumeKeepsTheTextSoFar(): void
    {
        $this->script(self::timeout('T1'), self::done([self::text('b'), self::text('c')]), self::done());
        $thread = $this->thread([new BetaAutoResumeMiddleware(maxResumes: 3)]);

        $stream = $thread->sendStream(self::USER);
        foreach ($stream as $event) {
            $thread->update(['serviceTier' => 'auto']);
            if ($event instanceof BetaRawContentBlockDeltaEvent && $event->delta instanceof BetaTextDelta && 'b' === $event->delta->text) {
                break;
            }
        }
        $stream->close();
        $thread->send(self::USER);

        $this->assertSame([2 => 'auto'], array_filter(array_map(static fn (array $body) => $body['service_tier'] ?? null, $this->bodies())));
        $this->assertSame(['type' => 'enabled'], $this->bodies()[2]['resumption']);
        $this->assertSame([self::USER, self::assistant(self::text('a'), self::text('b')), self::USER], $this->bodies()[2]['messages']);
    }

    #[Test]
    public function testNewMessageDropsTheCallersTokenAfterItsStreamWasLeft(): void
    {
        $this->script(self::done(), self::done(), self::done(), self::done());
        $thread = $this->thread([]);
        $thread->update(['resumption' => ['type' => 'enabled', 'token' => 'T1']]);
        $thread->sendStream(self::USER)->close();

        $thread->fork()->send();
        $thread->fork()->send(self::USER);
        $thread->update(['resumption' => ['type' => 'enabled', 'token' => 'T2']]);
        $thread->send(self::USER);

        $this->assertSame(['T1', null, 'T2'], array_column($this->resumes(), 0));
    }

    #[Test]
    public function testPauseWithNoTokenKeepsTheBetasOfItsRequest(): void
    {
        $this->script(self::reply('pause_turn', [self::SEARCH]), self::done());
        $thread = $this->thread([]);

        $thread->send(self::USER, self::BY_HAND);
        $thread->send();

        $this->assertStringContainsString(self::BETA, $this->headers('anthropic-beta')[1]);
    }

    /**
     * @param \Closure(BetaMessageThread): BetaMessage $resume
     */
    #[Test]
    #[DataProvider('laterCalls')]
    public function testCredentialsAndHeadersLastForOneTurn(\Closure $resume): void
    {
        $servers = static fn (string $token) => [['type' => 'url', 'name' => 'docs', 'url' => 'https://example.com/mcp', 'authorization_token' => $token]];
        $this->script(self::timeout('T1'), self::timeout('T2'), self::done(), self::done());
        $thread = $this->thread([new BetaAutoResumeMiddleware(maxResumes: 1)]);
        $thread->update(['mcpServers' => $servers('bob'), 'speed' => 'standard'], ['extraHeaders' => ['x-user' => 'bob']]);

        $thread->send(
            self::USER,
            ['mcpServers' => $servers('alice'), 'userProfileID' => 'alice', 'billingPolicy' => ['type' => 'billing_policy', 'billTo' => 'user_profile'], 'workspaceID' => 'alice', 'speed' => 'fast'],
            ['extraHeaders' => ['x-user' => 'alice'], 'extraBodyParams' => ['user' => 'alice']],
        );
        $resume($thread);
        $thread->send(self::USER);

        $this->assertSame(array_map($servers, ['alice', 'alice', 'alice', 'bob']), array_column($this->bodies(), 'mcp_servers'));
        foreach (['anthropic-user-profile-id', 'anthropic-workspace-id'] as $name) {
            $this->assertSame(['alice', 'alice', 'alice', ''], $this->headers($name));
        }
        $this->assertSame(['alice', 'alice', 'alice', 'bob'], $this->headers('x-user'));
        $this->assertSame([true, true, true, false], array_map(static fn (array $body) => isset($body['billing_policy']), $this->bodies()));
        $this->assertSame([true, true, false, false], array_map(static fn (array $body) => isset($body['user']), $this->bodies()));
        $this->assertSame('fast', $this->bodies()[2]['speed']);
    }

    /**
     * @return iterable<string,array{\Closure(BetaMessageThread): BetaMessage}>
     */
    public static function laterCalls(): iterable
    {
        yield 'thread' => [static fn (BetaMessageThread $thread) => $thread->send()];

        yield 'fork' => [static fn (BetaMessageThread $thread) => $thread->fork()->send()];

        yield 'tool runner' => [static fn (BetaMessageThread $thread) => $thread->toolRunner()->runUntilDone()];
    }

    #[Test]
    public function testNullRequestOptionClearsThatOfTheThreadForOneCall(): void
    {
        $this->script(self::timeout('T1'), self::done(), self::done());
        $thread = $this->thread([new BetaAutoResumeMiddleware(maxResumes: 1)]);
        $thread->update([], ['extraHeaders' => ['x-user' => 'bob']]);

        $thread->send(self::USER, requestOptions: ['extraHeaders' => null]);
        $thread->send(self::USER);

        $this->assertSame(['', '', 'bob'], $this->headers('x-user'));
    }

    #[Test]
    public function testMiddlewareGivenToBothTheClientAndTheThreadRunsOnce(): void
    {
        $this->script(self::timeout('T1'), self::done());
        $mark = static function (RequestInterface $request, \Closure $next): ResponseInterface {
            $response = $next($request->withAddedHeader('x-ran', '1'));
            assert($response instanceof ResponseInterface);

            return $response;
        };
        $middleware = [$mark, new BetaAutoResumeMiddleware(maxResumes: 3)];

        $this->client($middleware)->beta->messages->thread(maxTokens: 8000, model: 'm', requestOptions: ['middleware' => $middleware])->send(self::USER);

        $this->assertSame(['1', '1'], $this->headers('x-ran'));
    }

    #[Test]
    public function testDebugInfoLeavesOutTheCredentialsOfACall(): void
    {
        $notFound = self::response(404, self::json(['error' => ['details' => ['error_code' => 'thread_not_found']]]));
        $this->script(self::timeout('T1'), $notFound, self::timeout('T2'));
        $thread = $this->thread([new BetaAutoResumeMiddleware(maxResumes: 1)]);

        $thread->send(self::USER, ['userProfileID' => 'alice'], ['extraHeaders' => ['Authorization' => 'alice']]);

        // The client's mock transport records every request.
        $this->assertStringNotContainsString('alice', print_r(['client' => null] + $thread->__debugInfo(), true));
    }

    #[Test]
    public function testFallbackCreditTokenLastsForOneCall(): void
    {
        $this->script(self::reply('pause_turn', [self::SEARCH]), self::done());
        $thread = $this->thread([]);

        $thread->send(self::USER, ['fallbackCreditToken' => 'credit']);
        $thread->send();

        $this->assertSame(['credit', null], array_map(static fn (array $body) => $body['fallback_credit_token'] ?? null, $this->bodies()));
    }

    #[Test]
    public function testCallOnlyFieldsAreUpToDate(): void
    {
        $this->assertEqualsCanonicalizing(
            [
                'betas', 'billingPolicy', 'cacheControl', 'compaction', 'container', 'contextManagement', 'diagnostics', 'fallbackCreditToken',
                'fallbacks', 'inferenceGeo', 'maxTokens', 'mcpServers', 'messages', 'metadata', 'model', 'outputConfig', 'outputFormat',
                'requestOptions', 'resumption', 'serverTimeoutMinutes', 'serviceTier', 'speed', 'stopSequences', 'system', 'thinking', 'thread',
                'toolChoice', 'tools', 'userProfileID', 'workspaceID',
            ],
            array_column((new \ReflectionMethod(MessagesService::class, 'create'))->getParameters(), 'name'),
            'If a resume must not send a new field again, mark it as stale in BetaMessageThread::continued(). Then update this list',
        );
    }

    #[Test]
    public function testUpdateAfterAStopReplacesTheFieldsItNames(): void
    {
        $this->script(self::timeout('T'), self::done(), self::done(), self::done());
        $thread = $this->thread([]);
        $thread->send(self::USER, ['model' => 'other', 'maxTokens' => 9000], ['extraHeaders' => ['x-user' => 'alice']]);
        $earlierFork = $thread->fork();

        $thread->update(['maxTokens' => 8000], ['extraHeaders' => ['x-user' => 'bob']]);
        $thread->fork()->send();
        $thread->send();
        $earlierFork->send();

        $this->assertSame([9000, 8000, 8000, 9000], array_column($this->bodies(), 'max_tokens'));
        $this->assertSame(['alice', 'bob', 'bob', 'alice'], $this->headers('x-user'));
        $this->assertSame('other', $this->bodies()[2]['model']);
    }

    #[Test]
    public function testUpdateDuringATurnReplacesItsFieldsFromTheNextCall(): void
    {
        $this->script(self::timeout('T1'), self::timeout('T2'), self::done());
        $thread = $this->thread([new BetaAutoResumeMiddleware(maxResumes: 1)]);

        $stream = $thread->sendStream(self::USER, ['maxTokens' => 9000]);
        $thread->update(['maxTokens' => 10000]);
        iterator_to_array($stream);
        $thread->send();

        $this->assertSame([9000, 9000, 10000], array_column($this->bodies(), 'max_tokens'));
    }

    #[Test]
    public function testSetMessagesParamsAfterAStopReplacesTheFieldsItChanges(): void
    {
        $this->script(self::timeout('T'), self::done());
        $thread = $this->thread([]);
        $thread->send(self::USER, ['model' => 'other', 'maxTokens' => 9000]);

        $runner = $thread->toolRunner();
        $runner->setMessagesParams(static fn (array $params) => [...$params, 'maxTokens' => 10000]);
        $runner->runUntilDone();

        $this->assertSame(10000, $this->bodies()[1]['max_tokens']);
        $this->assertSame('other', $this->bodies()[1]['model']);
    }

    #[Test]
    public function testToolRunnerResumesWithTheHeadersOfTheStopUnlessItChangesItsOwn(): void
    {
        $this->script(self::timeout('T1'), self::timeout('T2'), self::timeout('T3'), self::done());
        $thread = $this->thread([]);
        $thread->send(self::USER, requestOptions: ['extraHeaders' => ['x-user' => 'alice']]);

        foreach ([['maxRetries' => 1], ['extraHeaders' => ['x-user' => 'bob']], []] as $options) {
            $runner = $thread->toolRunner();
            $runner->setMessagesParams(['requestOptions' => $options]);
            $runner->runUntilDone();
        }

        $this->assertSame(['alice', 'alice', 'bob', ''], $this->headers('x-user'));
    }

    #[Test]
    public function testUpdateToTheContainerOfTheStopKeepsItsSkills(): void
    {
        $this->script(self::reply('pause_turn', [self::SEARCH], token: 'P', container: self::CONTAINER), self::done(), self::done());
        $thread = $this->thread([]);
        $thread->send(self::USER, ['container' => ['skills' => []]]);

        foreach (['c1', ['id' => 'c1']] as $i => $container) {
            $fork = $thread->fork();
            $fork->update(['container' => $container]);
            $fork->send();

            $this->assertSame(['id' => 'c1', 'skills' => []], $this->bodies()[$i + 1]['container']);
        }
    }

    /**
     * @param array<string,mixed> $updated
     * @param array<string,mixed> $passed
     * @param array<string,mixed>|string $expected
     */
    #[Test]
    #[DataProvider('containers')]
    public function testResumeKeepsAContainerIDNamedAfterTheStop(array $updated, array $passed, array|string $expected): void
    {
        $this->script(self::reply('pause_turn', [self::SEARCH], token: 'P', container: self::CONTAINER), self::done());
        $thread = $this->thread([]);
        $thread->send(self::USER, ['container' => 'earlier']);

        $thread->update($updated);
        $thread->send(params: $passed);

        $this->assertSame($expected, $this->bodies()[1]['container']);
    }

    /**
     * @return iterable<string,array{array<string,mixed>,array<string,mixed>,array<string,mixed>|string}>
     */
    public static function containers(): iterable
    {
        yield 'updated' => [['container' => 'mine'], [], 'mine'];

        yield 'passed' => [[], ['container' => ['id' => 'mine']], ['id' => 'mine']];

        yield 'passed with no ID' => [[], ['container' => ['skills' => []]], ['id' => 'c1', 'skills' => []]];

        yield 'named before the stop' => [[], [], 'c1'];
    }

    #[Test]
    public function testToolRunnerWithNoThreadSendsAPauseWithNoTokenWithResumptionDisabled(): void
    {
        $this->script(self::reply('pause_turn', [self::SEARCH]), self::done());

        $this->runTools(false, [], self::BY_HAND);

        $this->assertSame(['type' => 'disabled'], $this->bodies()[1]['resumption']);
    }

    #[Test]
    #[DataProvider('threading')]
    public function testToolRunnerGivenATokenRunsTheCallsOfThePausedTurn(bool $thread): void
    {
        $this->script(self::reply('tool_use', [self::B]), self::done());

        $this->runTools($thread, [], ['resumption' => ['type' => 'enabled', 'token' => 'T']], [self::USER, self::assistant(self::A)]);

        $this->assertSame(['one', 'two-two'], $this->ran);
        $this->assertSame(['type' => 'enabled'], $this->bodies()[1]['resumption']);
    }

    #[Test]
    #[DataProvider('threading')]
    public function testToolRunnerRunsTheCallsOfAResumedTurn(bool $thread): void
    {
        $this->script(self::timeout('T1', [self::A, self::B], cut: 5), self::reply('tool_use', [self::B], replayed: 5), self::done());

        $this->runTools($thread, [new BetaAutoResumeMiddleware(maxResumes: 3)]);

        $this->assertSame(['one', 'two-two'], $this->ran);
    }

    #[Test]
    #[DataProvider('threading')]
    public function testToolRunnerRetryOfAResumeSendsTheSameTokenAndContainer(bool $thread): void
    {
        $this->script(
            self::reply('pause_turn', [self::SEARCH], token: 'P'),
            self::reply('max_tokens', [], token: 'T', container: self::CONTAINER),
            self::reply('tool_use', [self::A], container: ['id' => 'c2'] + self::CONTAINER),
            self::done(),
        );
        $runner = $this->client([])->beta->messages->toolRunner(8000, [self::USER], 'm', extraParams: self::BY_HAND, thread: $thread ? null : false);

        self::retryAtMaxTokens($runner);

        $this->assertSame(['P', 'P', null], array_column($this->resumes(), 0));
        $this->assertSame([null, null, null, 'c2'], array_map(static fn (array $body) => $body['container'] ?? null, $this->bodies()));
    }

    #[Test]
    #[DataProvider('threading')]
    public function testToolRunnerRetryKeepsAContainerIDNamedAfterTheStop(bool $thread): void
    {
        $this->script(self::reply('pause_turn', [self::SEARCH], token: 'P', container: self::CONTAINER), self::reply('max_tokens', [], token: 'T'), self::done());
        $runner = $this->client([])->beta->messages->toolRunner(8000, [self::USER], 'm', extraParams: self::BY_HAND + ['container' => 'earlier'], thread: $thread ? null : false);

        self::retryAtMaxTokens($runner, ['container' => 'mine']);

        $this->assertSame(['earlier', 'c1', 'mine'], array_column($this->bodies(), 'container'));
    }

    /**
     * @return iterable<string,array{bool}>
     */
    public static function threading(): iterable
    {
        yield 'thread' => [true];

        yield 'no thread' => [false];
    }

    /**
     * @param list<mixed>|null $incompleteContent
     * @param list<string> $ran
     */
    #[Test]
    #[DataProvider('repliesWithAFallback')]
    public function testToolRunnerSkipsTheCallsBeforeAFallbackOnlyWithTheBeta(?array $incompleteContent, array $ran): void
    {
        $fallback = ['type' => 'fallback', 'from' => ['model' => 'a'], 'to' => ['model' => 'b'], 'trigger' => ['type' => 'refusal', 'category' => 'cyber']];
        $reply = self::messageOf(1, self::reply('tool_use', [self::A, $fallback, self::B]));
        $this->script(self::response(200, self::json(['incomplete_content' => $incompleteContent] + $reply)), self::done());

        $this->runTools(true, []);

        $this->assertSame($ran, $this->ran);
    }

    /**
     * @return iterable<string,array{list<mixed>|null,list<string>}>
     */
    public static function repliesWithAFallback(): iterable
    {
        yield 'with the beta' => [[], ['two-two']];

        yield 'without the beta' => [null, ['one', 'two-two']];
    }

    #[Test]
    public function testResumedTurnHasItsParsedOutput(): void
    {
        $place = new class() implements StructuredOutputModel {
            use StructuredOutputModelTrait;

            public string $city;
        };
        $this->script(self::reply('pause_turn', [self::SEARCH], token: 'P'), self::done([self::text('{"city":"Paris"}')]));

        $reply = $this->thread([new BetaAutoResumeMiddleware(maxResumes: 3)])->send(self::USER, ['outputConfig' => ['format' => $place::class]]);

        $this->assertInstanceOf($place::class, $reply->parsedOutput());
    }

    #[Test]
    public function testResumeThatLosesTheThreadAgainStopsThreading(): void
    {
        $notFound = static fn () => self::response(404, self::json(['error' => ['details' => ['error_code' => 'thread_not_found']]]));
        $this->script(self::done(), $notFound(), self::timeout('T1'), $notFound(), self::done());
        $client = $this->client([new BetaAutoResumeMiddleware(maxResumes: 3)]);
        $thread = $client->beta->messages->thread(maxTokens: 8000, model: 'm', unsupportedRequestBehavior: UnsupportedRequestBehavior::CONTINUE_UNTHREADED);

        $thread->send(self::USER);
        $thread->send(self::USER);

        $this->assertArrayNotHasKey('thread', $this->bodies()[4]);
    }

    #[Test]
    public function testResumeOfALostThreadKeepsTheCacheBreakpointsOfItsTurn(): void
    {
        $cached = ['role' => 'user', 'content' => [self::text('hi') + ['cache_control' => ['type' => 'ephemeral']]]];
        $notFound = self::response(404, self::json(['error' => ['details' => ['error_code' => 'thread_not_found']]]));
        $this->script(self::done(), self::timeout('T1'), $notFound, self::done());
        $thread = $this->thread([new BetaAutoResumeMiddleware(maxResumes: 3)]);

        $thread->send($cached);
        $thread->send($cached);

        $this->assertSame(
            [['role' => 'user', 'content' => [self::text('hi')]], self::assistant(self::text('end')), $cached, self::assistant(self::text('a'))],
            $this->bodies()[3]['messages'],
        );
    }

    #[Test]
    public function testResumedTurnCanHaveANumberThatOverflows(): void
    {
        $json = self::json(self::messageOf(1, self::timeout('T1', [self::A])));
        $this->script(self::response(200, str_replace('"one"', '1e999', $json)), self::done());

        $reply = $this->thread([new BetaAutoResumeMiddleware(maxResumes: 3)])->send(self::USER);

        $this->assertSame(['path' => INF], $reply->content[0]['input'] ?? null);
    }

    #[Test]
    public function testToolRunnerWithNoThreadResumesAPauseThatTheCallerPushes(): void
    {
        $this->script(self::reply('pause_turn', [[...self::SEARCH, 'input' => ['filter' => new \stdClass]]], token: 'P', container: self::CONTAINER), self::done());
        $runner = $this->client([])->beta->messages->toolRunner(8000, [self::USER], 'm', maxIterations: 2, extraParams: self::BY_HAND, thread: false);

        foreach ($runner as $message) {
            $runner->pushMessages(['role' => 'assistant', 'content' => self::dump($message->content)]);
        }

        $this->assertSame(['type' => 'enabled', 'token' => 'P'], $this->bodies()[1]['resumption']);
        $this->assertSame('c1', $this->bodies()[1]['container']);
    }

    #[Test]
    public function testToolRunnerRetryAtTheLimitIsSentWithItsCacheBreakpoints(): void
    {
        $cached = ['role' => 'user', 'content' => [self::text('hi') + ['cache_control' => ['type' => 'ephemeral']]]];
        $this->script(self::done(), self::timeout('T1'), self::reply('max_tokens', [], token: 'T2'), self::done());
        $thread = $this->thread([new BetaAutoResumeMiddleware(maxResumes: 0)]);
        $thread->send($cached);
        $thread->send(self::USER);

        self::retryAtMaxTokens($thread->toolRunner());

        $this->assertSame([null, 'T1', 'T1'], array_column($this->resumes(), 0));
        $this->assertSame([$cached, self::assistant(self::text('end')), self::USER, self::assistant(self::text('a'))], $this->bodies()[3]['messages']);
    }

    #[Test]
    public function testToolRunnerResumesAPushedReplyBeforeItSendsToolChanges(): void
    {
        $this->script(self::timeout('T'), self::done());
        $runner = $this->client([])->beta->messages->toolRunner(8000, [self::USER], 'm', maxIterations: 2, extraParams: self::BY_HAND);

        foreach ($runner as $message) {
            $runner->pushMessages($message);
            $runner->removeTools('read');
        }

        $this->assertSame([['T', []]], $this->resumes());
    }

    /**
     * @param list<string> $roles
     */
    #[Test]
    #[DataProvider('resumptionTypes')]
    public function testToolRunnerAnswersThePushedCallsOfAStopOnlyIfItDoesNotResume(string $type, array $roles): void
    {
        $this->script(self::timeout('T', [self::A]), self::done());
        $runner = $this->client([])->beta->messages->toolRunner(8000, [self::USER], 'm', maxIterations: 2, extraParams: self::BY_HAND);

        foreach ($runner as $message) {
            $runner->pushMessages($message);
            $runner->setMessagesParams(['resumption' => ['type' => $type]]);
        }

        $this->assertSame($roles, array_column((array) $this->bodies()[1]['messages'], 'role'));
    }

    /**
     * @return iterable<string,array{string,list<string>}>
     */
    public static function resumptionTypes(): iterable
    {
        yield 'enabled' => ['enabled', []];

        yield 'disabled' => ['disabled', ['user']];
    }

    #[Test]
    #[DataProvider('tokens')]
    public function testNewToolRunnerResumesBeforeItSendsToolChanges(?string $token): void
    {
        $this->script(self::reply('pause_turn', [self::SEARCH], token: $token), self::done());
        $thread = $this->thread([new BetaAutoResumeMiddleware(maxResumes: 0)]);
        $thread->send(self::USER);

        $runner = $thread->toolRunner();
        $runner->addTools(['name' => 'write', 'inputSchema' => ['type' => 'object']]);
        $runner->runUntilDone();

        $this->assertSame([], $this->bodies()[1]['messages']);
    }

    /**
     * @return iterable<string,array{string|null}>
     */
    public static function tokens(): iterable
    {
        yield 'token' => ['P'];

        yield 'no token' => [null];
    }

    #[Test]
    public function testNewToolRunnerResumesBeforeItCompactsAfterAResumeWasLeft(): void
    {
        $this->script(self::timeout('T1'), self::done(), self::done(), self::done());
        $thread = $this->thread([new BetaAutoResumeMiddleware(maxResumes: 0)]);
        $thread->send(self::USER);
        foreach ($thread->sendStream() as $event) {
            if ($event instanceof BetaRawContentBlockDeltaEvent) {
                break;
            }
        }

        $runner = $thread->toolRunner();
        $runner->compactBeforeNextTurn();
        $runner->getIterator()->current();

        $this->assertSame(['T1', 'T1'], array_column($this->resumes(), 0));
    }

    /**
     * @param list<array<string,mixed>> $blocks
     */
    #[Test]
    #[DataProvider('cutTurns')]
    public function testToolRunnerSkipsACompactionThatTheApiWouldReject(array $blocks, int $requests): void
    {
        $this->script(self::timeout('T', $blocks), self::timeout(null, [self::LONG], cut: 5), self::done());
        $thread = $this->thread([new BetaAutoResumeMiddleware(maxResumes: 0)]);
        $thread->send(self::USER);
        $runner = $thread->toolRunner();
        $runner->compactBeforeNextTurn();
        set_error_handler(static fn () => true, E_USER_WARNING);

        try {
            $runner->runUntilDone();
        } finally {
            restore_error_handler();
        }

        $this->assertCount($requests, $this->bodies());
    }

    /**
     * @return iterable<string,array{list<array<string,mixed>>,int}>
     */
    public static function cutTurns(): iterable
    {
        yield 'unanswered call' => [[self::A, self::text('a')], 2];

        yield 'thinking' => [[['type' => 'thinking', 'signature' => 'S', 'thinking' => 'plan']], 2];

        yield 'server tool' => [[self::SEARCH], 2];

        yield 'text' => [[self::text('a')], 3];
    }

    #[Test]
    public function testToolRunnerWithNoThreadStopsAtADeclinedPause(): void
    {
        $this->script(self::reply('pause_turn', [self::SEARCH], token: 'P1'), self::reply('pause_turn', [self::SEARCH], token: 'P2'));

        $this->runTools(false, [new BetaAutoResumeMiddleware(maxResumes: 1)]);

        $this->assertCount(2, $this->bodies());
    }

    /**
     * @param list<BetaAutoResumeMiddleware> $middleware
     */
    private function thread(array $middleware): BetaMessageThread
    {
        return $this->client($middleware)->beta->messages->thread(maxTokens: 8000, model: 'm');
    }

    /**
     * @param array<string,mixed>|null $message
     * @param array<string,mixed> $params
     */
    private function send(bool $stream, BetaMessageThread $thread, ?array $message = null, array $params = []): BetaMessage
    {
        return $stream ? $this->accumulate($thread->sendStream($message, $params)) : $thread->send($message, $params);
    }

    /**
     * @param list<BetaAutoResumeMiddleware> $middleware
     * @param array<string,mixed> $params
     * @param list<array<string,mixed>> $messages
     */
    private function runTools(bool $thread, array $middleware, array $params = [], array $messages = [self::USER]): void
    {
        $tool = new BetaRunnableTool(
            definition: ['name' => 'read', 'input_schema' => ['type' => 'object']],
            run: function (array $input): string {
                $this->ran[] = $input['path'];

                return 'ok';
            },
        );
        $this->client($middleware)->beta->messages->toolRunner(8000, $messages, 'm', [$tool], extraParams: $params, thread: $thread ? null : false)->runUntilDone();
    }

    /**
     * @param array<string,mixed> $params
     */
    private static function retryAtMaxTokens(BetaToolRunner $runner, array $params = []): void
    {
        foreach ($runner as $message) {
            if ('max_tokens' === $message->stopReason) {
                $runner->setMessagesParams(['maxTokens' => 9000] + $params);
            }
        }
    }
}
