<?php

declare(strict_types=1);

namespace Tests\Lib\Middleware;

use Anthropic\Client;
use Anthropic\Core\Exceptions\APIConnectionException;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Exceptions\APITimeoutException;
use Anthropic\Core\Exceptions\RetryableException;
use Anthropic\Core\Util;
use Anthropic\Lib\Middleware\BetaAutoResumeContext;
use Anthropic\Lib\Middleware\BetaAutoResumeMiddleware;
use Anthropic\Lib\Middleware\RefusalFallbackMiddleware;
use Anthropic\Lib\Streaming\MessageAccumulator;
use Anthropic\Vertex\Client as VertexClient;
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Psr7\NoSeekStream;
use GuzzleHttp\Psr7\PumpStream;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Utils;
use Http\Mock\Client as MockClient;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamFactoryInterface;

/**
 * @internal
 */
#[CoversNothing]
final class BetaAutoResumeMiddlewareTest extends ResumptionTestCase
{
    #[DataProvider('modes')]
    public function testJoinsTextCutTwice(bool $stream): void
    {
        $thinking = ['type' => 'thinking', 'signature' => 'S', 'thinking' => 'plan'];
        $this->script(
            self::timeout('T1', [$thinking, self::LONG], cut: 6),
            self::reply('max_tokens', [self::LONG], token: 'T2', cut: 12, replayed: 6),
            self::done([self::LONG], replayed: 12),
        );
        $seen = [];
        $shouldResume = static function (BetaAutoResumeContext $context) use (&$seen): bool {
            $seen[] = [$context->message->id, $context->requestID, $context->resumesTaken, $context->message->usage->outputTokens];

            return true;
        };

        $message = $this->call($stream, [new BetaAutoResumeMiddleware(shouldResume: $shouldResume)]);

        $this->assertSame([$thinking, self::LONG], self::dump($message->content));
        $this->assertSame([['T1', [self::assistant($thinking)]], ['T2', [self::assistant($thinking)]]], $this->resumes());
        $this->assertSame([['m1', 'r1', ['server_timeout' => 0], 5], ['m2', 'r2', ['server_timeout' => 1, 'max_tokens' => 0], 10]], $seen);
        $this->assertSame([30, 15], [$message->usage->inputTokens, $message->usage->outputTokens]);
        $this->assertCount(3, $message->usage->iterations ?? []);
        if ($stream) {
            $this->assertSame(self::LONG['text'], $this->shownText);
        }
    }

    #[DataProvider('modes')]
    public function testShouldResumeDeclines(bool $stream): void
    {
        $this->script(self::timeout('T1', [self::A, self::B], cut: 5));

        $message = $this->call($stream, [new BetaAutoResumeMiddleware(shouldResume: static fn () => false)]);

        $this->assertSame([self::A], self::dump($message->content));
        $this->assertSame('T1', $message->stopDetails->resumption->token ?? null);
        $this->assertEquals([['type' => 'incomplete_tool_use', 'tool_use_id' => 'b', 'name' => 'read', 'partial_json' => '{"pat']], self::dump($message->incompleteContent));
    }

    #[DataProvider('modes')]
    public function testErrorInShouldResumeIsThrownAsItIs(bool $stream): void
    {
        $this->script(self::timeout('T1'));
        $error = new \RuntimeException('no');

        $this->expectExceptionObject($error);
        $this->call($stream, [new BetaAutoResumeMiddleware(shouldResume: static fn () => throw $error)]);
    }

    /**
     * @param array<string,mixed> $params
     */
    #[DataProvider('requests')]
    public function testEnablesResumption(array $params, ?string $type): void
    {
        $this->script(self::done());

        $this->call(false, params: $params);

        $this->assertSame($type, Util::dig($this->bodies()[0]['resumption'] ?? null, 'type'));
    }

    /**
     * @return iterable<string,array{array<string,mixed>,string|null}>
     */
    public static function requests(): iterable
    {
        yield 'tool result' => [['messages' => [['role' => 'user', 'content' => [['type' => 'tool_result', 'toolUseID' => 'a']]]]], 'enabled'];

        yield 'paused turn' => [['messages' => [self::USER, self::assistant(self::SEARCH)]], null];

        yield 'disabled' => [['resumption' => ['type' => 'disabled']], 'disabled'];

        yield 'thread' => [['thread' => ['type' => 'create']], null];
    }

    public function testRequiresALimit(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new BetaAutoResumeMiddleware;
    }

    public function testTwoInstancesStopAtMaxResumes(): void
    {
        $this->script(self::timeout('T1'), self::timeout('T2'), self::done());

        $message = $this->call(false, [new BetaAutoResumeMiddleware(maxResumes: 1), new BetaAutoResumeMiddleware(maxResumes: 1)]);

        $this->assertSame('T2', $message->stopDetails->resumption->token ?? null);
    }

    public function testThrowsAfterRefusalFallbackMiddleware(): void
    {
        $this->expectExceptionMessage('does not support `resumption`');
        $this->call(false, [new RefusalFallbackMiddleware([['model' => 'other']]), new BetaAutoResumeMiddleware(maxResumes: 3)]);
    }

    public function testStableMessagesAndCountTokensPassThrough(): void
    {
        $this->script(self::done(), self::response(200, '{"input_tokens":1}'));
        $client = $this->client([new BetaAutoResumeMiddleware(maxResumes: 3)]);

        $client->messages->create(maxTokens: 8000, messages: [self::USER], model: 'm');
        $client->beta->messages->countTokens(messages: [self::USER], model: 'm');

        $this->assertArrayNotHasKey('resumption', $this->bodies()[0]);
        $this->assertStringNotContainsString(self::BETA, implode(',', $this->headers('anthropic-beta')));
    }

    #[DataProvider('modes')]
    public function testBlocksGoBackAsTheApiSentThem(bool $stream): void
    {
        $blocks = [
            [...self::A, 'input' => ['filter' => new \stdClass, 'ratio' => 1.0]],
            ['type' => 'new_text', 'value' => 'abcdef', 'signature' => 's'],
        ];
        $this->script(self::timeout('T1', $blocks), self::done());

        $this->call($stream);

        $this->assertStringContainsString(self::json($blocks), (string) $this->requests[1]->getBody());
    }

    public function testResumeKeepsTheSkillsOfTheContainer(): void
    {
        $this->script(self::reply('pause_turn', [self::SEARCH], token: 'P', container: self::CONTAINER), self::done());

        $this->call(false, params: ['container' => ['skills' => []]]);

        $this->assertSame(['skills' => [], 'id' => 'c1'], $this->bodies()[1]['container']);
    }

    public function testUsageListsTheIterationsOfEachResponse(): void
    {
        $usage = ['input_tokens' => 10, 'output_tokens' => 5, 'iterations' => [
            ['type' => 'message', 'model' => null],
            ['type' => 'message', 'model' => 'm'],
            ['type' => 'fallback_message', 'model' => 'other'],
        ]];
        $this->script(self::response(200, self::json(['model' => 'other', 'usage' => $usage] + self::messageOf(1, self::timeout('T')))), self::done());

        $this->assertSame(['m', 'm', 'other', 'm'], array_column(self::dump($this->call(false)->usage->iterations), 'model'));
    }

    public function testEachResumeHasTheRetriesOfTheClient(): void
    {
        $this->script(self::timeout('T1'), self::error(529), self::timeout('T2'), self::error(529), new RetryableException);

        try {
            $this->call(false, maxRetries: 1);
            $this->fail('Expected a RetryableException');
        } catch (RetryableException) {
        }

        $this->assertSame(['0', '0', '1', '0', '1'], $this->headers('x-stainless-retry-count'));
    }

    public function testStreamedCitationsGoBack(): void
    {
        $citation = ['type' => 'char_location', 'cited_text' => 'a'];
        $events = self::eventsOf(1, self::timeout('T1'));
        $events[2]['delta'] = ['type' => 'citations_delta', 'citation' => $citation];
        $this->script(self::sse($events), self::done());

        $this->call(true);

        $this->assertSame([['T1', [self::assistant(['type' => 'text', 'text' => '', 'citations' => [$citation]])]]], $this->resumes());
    }

    public function testBlockThatReplacesACutOneInTheSameResponseIsStarted(): void
    {
        $events = self::eventsOf(1, self::done());
        array_splice($events, 1, 0, self::blockEventsOf(0, ['type' => 'thinking', 'signature' => '', 'thinking' => ''], [['plan', false]], incomplete: true));
        $this->script(self::sse($events));

        $this->assertSame([self::text('end')], self::dump($this->call(true)->content));
    }

    public function testResumeThatArrivesWholeInMessageStartIsStreamed(): void
    {
        $whole = self::messageOf(2, self::reply('tool_use', [self::A], container: self::CONTAINER));
        $this->script(self::timeout('T1'), self::sse([['type' => 'message_start', 'message' => $whole], ['type' => 'message_stop']]));

        $message = $this->call(true);

        $this->assertSame([self::text('a'), self::A], self::dump($message->content));
        $this->assertSame(['tool_use', 'c1', 10], [$message->stopReason, $message->container?->id, $message->usage->outputTokens]);
    }

    public function testResumeThatEndsInsideTheCutBlockKeepsItsText(): void
    {
        $this->script(self::timeout('T1', [self::LONG], cut: 4), self::sse(array_slice(self::eventsOf(2, self::done([self::LONG], replayed: 4)), 0, 4)));

        $this->assertSame([self::text('Take thr')], self::dump($this->call(true)->content));
    }

    public function testShouldResumeCanDeclineATurnWithANumberThatOverflows(): void
    {
        $json = self::json(self::messageOf(1, self::timeout('T1', [self::A])));
        $this->script(self::response(200, str_replace('"one"', '1e999', $json)));

        $message = $this->call(false, [new BetaAutoResumeMiddleware(shouldResume: static fn () => false)]);

        $this->assertSame(['path' => INF], $message->content[0]['input'] ?? null);
    }

    public function testHttpErrorInShouldResumeDoesNotStartTheTurnOver(): void
    {
        $this->script(self::timeout('T1'), self::done());

        try {
            $this->call(false, [new BetaAutoResumeMiddleware(shouldResume: static fn (BetaAutoResumeContext $context) => throw new ConnectException('no', $context->request))]);
        } catch (\Exception) {
        }

        $this->assertCount(1, $this->requests);
    }

    public function testErrorEventOfTheFirstResponseHasThePathThatWasSent(): void
    {
        $this->script(self::sse([['type' => 'error', 'error' => ['message' => 'Overloaded']]]));
        $client = VertexClient::withAccessToken('t', region: 'r', projectId: 'p', requestOptions: ['transporter' => $this, 'middleware' => [new BetaAutoResumeMiddleware(maxResumes: 3)]]);

        $this->expectExceptionMessageMatches('/Overloaded .*m:streamRawPredict/');
        $this->accumulate($client->beta->messages->createStream(maxTokens: 8000, messages: [self::USER], model: 'm'));
    }

    public function testErrorEventOfAResumeHasItsRequestID(): void
    {
        $this->script(self::timeout('T1'), self::sse([['type' => 'error']])->withHeader('request-id', 'r2'));

        $this->expectExceptionMessage('request_id: r2');
        $this->call(true);
    }

    public function testDroppedConnectionIsAConnectionError(): void
    {
        $this->script(self::response(200, '')->withBody(new PumpStream(static fn () => throw new \RuntimeException('dropped'))));

        $this->expectException(APIConnectionException::class);
        $this->call(false);
    }

    #[DataProvider('modes')]
    public function testResumeThatTimesOutIsATimeoutError(bool $stream): void
    {
        $this->script(self::timeout('T1'), new APITimeoutException(new Request('POST', '/')));

        $this->expectException(APITimeoutException::class);
        $this->call($stream, maxRetries: 0);
    }

    public function testEmptyBodyIsAConnectionError(): void
    {
        $this->script(self::response(200, ''));

        $this->expectException(APIConnectionException::class);
        $this->call(false);
    }

    public function testPingsAndRowsWithNoEventNameCanHaveAnyData(): void
    {
        $this->script(self::response(200, "event: ping\ndata: {}\n\nevent: ping\ndata: alive\n\ndata: [DONE]\n\n".self::sse(self::eventsOf(1, self::done()))->getBody(), 'text/event-stream'));

        $this->assertSame('end_turn', $this->call(true)->stopReason);
    }

    #[DataProvider('interruptedStreams')]
    public function testKeepsTheLastDeltaWithoutCompletingTheTurn(bool $resumed, bool $dropped): void
    {
        $events = self::eventsOf($resumed ? 2 : 1, self::timeout('unused'));
        array_pop($events); // No message_stop.
        $response = self::sse($events);
        if ($dropped) {
            $response = $response->withHeader('Content-Length', '99999');
        }
        if ($resumed) {
            $this->script(self::reply('server_timeout', [self::text('a')], token: 'T1', container: self::CONTAINER), $response);
        } else {
            $this->script($response);
        }

        $stream = $this->client([new BetaAutoResumeMiddleware(maxResumes: 3)])->beta->messages
            ->createStream(maxTokens: 8000, messages: [self::USER], model: 'm')
        ;
        $accumulator = MessageAccumulator::forBetaMessages();
        $failed = false;

        try {
            foreach ($stream as $event) {
                $accumulator->accumulate($event);
            }
        } catch (APIConnectionException) {
            $failed = true;
        }

        $this->assertSame($dropped, $failed);
        $this->assertCount($resumed ? 2 : 1, $this->requests);
        $this->assertFalse($accumulator->isComplete());
        $message = $accumulator->message();
        $this->assertSame('server_timeout', $message->stopReason);
        $this->assertSame($resumed ? 10 : 5, $message->usage->outputTokens);
        $this->assertSame($resumed ? 'c1' : null, $message->container?->id);
    }

    /**
     * @return iterable<string,array{bool,bool}>
     */
    public static function interruptedStreams(): iterable
    {
        yield 'connection drops' => [false, true];

        yield 'connection drops on resume' => [true, true];

        yield 'resume ends at EOF' => [true, false];
    }

    public function testConnectionCanDropAfterMessageStop(): void
    {
        $dropped = static fn (ResponseInterface $response) => $response->withHeader('Content-Length', '99999');
        $this->script($dropped(self::sse(self::eventsOf(1, self::timeout('T1')))), $dropped(self::sse(self::eventsOf(2, self::done()))));

        $this->assertSame('end_turn', $this->call(true)->stopReason);
    }

    public function testContentLengthIsDroppedWhenTheBodyChanges(): void
    {
        $this->script(self::done(), self::timeout('T1'), self::done());
        $params = ['requestOptions' => ['extraHeaders' => ['Content-Length' => '1']]];

        $this->call(true, params: $params);
        $this->call(true, params: [...$params, 'resumption' => ['type' => 'enabled']]);

        $this->assertSame(['', '1', ''], $this->headers('Content-Length'));
    }

    public function testResumeHoldsNoSpareCopiesOfTheBody(): void
    {
        $text = str_repeat('a', 4_000_000);
        $used = [];
        $measure = static function (RequestInterface $request, \Closure $next) use (&$used): ResponseInterface {
            gc_collect_cycles();
            $used[] = memory_get_usage();
            $response = $next($request);
            assert($response instanceof ResponseInterface);

            return $response;
        };
        $respond = static fn () => self::response(200, self::json(self::messageOf(1, self::timeout('T1'))));

        $this->call(false, [$measure, new BetaAutoResumeMiddleware(maxResumes: 1), $measure, $respond], ['system' => $text]);

        $this->assertLessThan(1.5 * strlen($text), max($used[1], $used[2]) - $used[0]);
    }

    public function testSendsAndResumesARequestWhoseBodyCannotSeek(): void
    {
        $outer = static function (RequestInterface $request, \Closure $next): ResponseInterface {
            $response = $next($request->withBody(new NoSeekStream($request->getBody())));
            assert($response instanceof ResponseInterface);

            return $response;
        };

        foreach ([[[], 2], [['resumption' => ['type' => 'enabled']], 2], [['resumption' => ['type' => 'disabled']], 1], [['thread' => ['type' => 'create']], 1]] as [$params, $requests]) {
            $this->script(self::timeout('T1'), self::done());
            $this->call(false, [$outer, new BetaAutoResumeMiddleware(maxResumes: 1)], $params);

            $this->assertCount($requests, $this->bodies());
        }
    }

    public function testLaterMiddlewareCanReadEveryBody(): void
    {
        $inner = function (RequestInterface $request, \Closure $next): ResponseInterface {
            $this->assertJson($request->getBody()->getContents());
            $response = $next($request);
            assert($response instanceof ResponseInterface);

            return $response;
        };

        foreach ([[], ['resumption' => ['type' => 'enabled']], ['resumption' => ['type' => 'disabled']], ['thread' => ['type' => 'create']]] as $params) {
            $this->script(self::timeout('T1'), self::error(529), self::done());
            $this->call(false, [new BetaAutoResumeMiddleware(maxResumes: 1), $inner], $params);
        }
    }

    public function testStreamFactoryCanLeaveTheCursorAtTheEnd(): void
    {
        $this->script(self::done());
        $factory = $this->createStub(StreamFactoryInterface::class);
        $factory->method('createStream')->willReturnCallback(static function (string $content) {
            $stream = Utils::streamFor();
            $stream->write($content);

            return $stream;
        });

        $this->assertSame('end_turn', $this->call(false, params: ['requestOptions' => ['streamFactory' => $factory]])->stopReason);
    }

    public function testRequestRedirectedToAGetPassesThrough(): void
    {
        $this->script(self::response(301, '')->withHeader('Location', '/moved/v1/messages'), self::error(405));

        $this->expectException(APIException::class);
        $this->call(false);
    }

    public function testReadThatTimesOutIsATimeoutError(): void
    {
        $this->script(self::response(200, '')->withBody(new PumpStream(static fn () => throw new \RuntimeException('stalled'), ['metadata' => ['timed_out' => true]])));

        $this->expectException(APITimeoutException::class);
        $this->call(false);
    }

    #[DataProvider('modes')]
    public function testStackTraceOfAFailedResumeOmitsCredentials(bool $stream): void
    {
        $transporter = new MockClient;
        $client = new Client(apiKey: 'my-secret-key', requestOptions: ['transporter' => $transporter, 'middleware' => [new BetaAutoResumeMiddleware(maxResumes: 3)]]);
        $params = ['maxTokens' => 8000, 'messages' => [self::USER], 'model' => 'm'];
        $stop = self::timeout('T1');

        foreach ([self::error(400), self::sse([])->withBody(new PumpStream(static fn () => throw new \RuntimeException('dropped')))] as $failure) {
            $transporter->addResponse($stream ? self::sse(self::eventsOf(1, $stop)) : self::response(200, self::json(self::messageOf(1, $stop))));
            $transporter->addResponse($failure);
            ini_set('zend.exception_ignore_args', '0');

            try {
                $stream ? [...$client->beta->messages->createStream(...$params)] : $client->beta->messages->create(...$params);
                $this->fail('Expected an APIException');
            } catch (APIException $e) {
                $this->assertCount(2, $transporter->getRequests());
                $transporter->reset();
                $this->assertStringNotContainsString('my-secret-key', print_r($e->getTrace(), true));
            } finally {
                ini_restore('zend.exception_ignore_args');
            }
        }
    }

    public function testClosingTheStreamClosesTheResponse(): void
    {
        foreach ([[self::done()], [self::timeout('T1'), self::done()]] as $replies) {
            $this->script(...$replies);
            $bodies = [];
            $inner = static function (RequestInterface $request, \Closure $next) use (&$bodies): ResponseInterface {
                $response = $next($request);
                assert($response instanceof ResponseInterface);
                $bodies[] = $response->getBody();

                return $response;
            };
            $stream = $this->client([new BetaAutoResumeMiddleware(maxResumes: 3), $inner])->beta->messages
                ->createStream(maxTokens: 8000, messages: [self::USER], model: 'm')
            ;
            foreach ($stream as $event) {
                if (count($bodies) === count($replies)) {
                    break;
                }
            }

            $stream->close();

            foreach ($bodies as $body) {
                $this->assertFalse($body->isReadable());
            }
        }
    }
}
