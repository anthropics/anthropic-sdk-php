<?php

namespace Tests\Core;

use Anthropic\Core\BaseClient;
use Anthropic\Core\Exceptions\APIConnectionException;
use Anthropic\Core\Exceptions\APIStatusException;
use Anthropic\Core\FileParam;
use Anthropic\Core\Implementation\StreamingHttpClient;
use Anthropic\RequestOptions;
use GuzzleHttp\Client as GuzzleClient;
use GuzzleHttp\Exception\ClientException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\HandlerStack;
use GuzzleHttp\Psr7\FnStream;
use GuzzleHttp\Psr7\NoSeekStream;
use GuzzleHttp\Psr7\Utils;
use Http\Client\Exception\HttpException;
use Http\Client\Exception\NetworkException;
use Http\Client\Exception\RequestException;
use Http\Discovery\Psr17FactoryDiscovery;
use Http\Mock\Client as MockClient;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * Records retry sleeps instead of sleeping, records the qualifiers in the options of each retried
 * attempt, and exposes the retry delay computation.
 */
class RetryTestClient extends BaseClient
{
    /** @var list<float> */
    public array $sleeps = [];

    /** @var list<array<string,string>|null> */
    public array $qualifiers = [];

    public function delay(int $retryCount, ?ResponseInterface $rsp): float
    {
        return $this->retryDelay($this->options, retryCount: $retryCount, rsp: $rsp);
    }

    protected function retryDelay(RequestOptions $opts, int $retryCount, ?ResponseInterface $rsp): float
    {
        $this->qualifiers[] = $opts->qualifiers();

        return parent::retryDelay($opts, retryCount: $retryCount, rsp: $rsp);
    }

    protected function sleep(float $seconds): void
    {
        $this->sleeps[] = $seconds;
    }
}

/**
 * Reads each request body to the end, as a real client does when it writes the body to the socket.
 */
class BodyReadingMockClient extends MockClient
{
    /** @var list<string> */
    public array $sent = [];

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        $this->sent[] = $request->getBody()->getContents();

        return parent::sendRequest($request);
    }
}

/**
 * @internal
 *
 * @coversNothing
 */
#[CoversNothing]
class RetryTest extends TestCase
{
    #[Test]
    public function testRetriesRetryableStatusThenSucceeds(): void
    {
        [$client, $transporter] = $this->buildClient();
        $transporter->addResponse($this->response(503)->withHeader('retry-after-ms', '1500'));
        $transporter->addResponse($this->response(200));

        $client->request('GET', '/');

        $requests = $transporter->getRequests();
        $this->assertCount(2, $requests);
        // Some generated SDKs omit the X-Stainless-Retry-Count header entirely.
        if ($requests[0]->hasHeader('x-stainless-retry-count')) {
            $this->assertSame('0', $requests[0]->getHeaderLine('x-stainless-retry-count'));
            $this->assertSame('1', $requests[1]->getHeaderLine('x-stainless-retry-count'));
        }
        $this->assertSame([1.5], $client->sleeps);
    }

    #[Test]
    public function testMiddlewareSendsAFollowUpRequestWithTheRetriesOfTheClient(): void
    {
        [$client, $transporter] = $this->buildClient();
        $transporter->addResponse($this->response(200));
        $transporter->addResponse($this->response(503));
        $transporter->addResponse($this->response(200));

        $middleware = static function (RequestInterface $request, \Closure $next, RequestOptions $options) use ($transporter): ResponseInterface {
            /** @var \Closure(RequestInterface): ResponseInterface $next */
            $response = $next($request);
            $transporter->addException(new NetworkException('connection reset', $request));

            return $options->client()?->sendWithRetries($options, static fn () => $next($request)) ?? $response;
        };
        $client->request('POST', '/', options: ['middleware' => [$middleware]]);

        $this->assertCount(4, $transporter->getRequests());
        $this->assertCount(2, $client->sleeps);
    }

    #[Test]
    public function testFailedFollowUpRequestEndsTheCall(): void
    {
        $req = Psr17FactoryDiscovery::findRequestFactory()->createRequest('POST', 'http://localhost');
        $cases = [
            [fn () => $this->response(503), 2, APIStatusException::class],
            [static fn () => throw new NetworkException('connection reset', $req), 2, APIConnectionException::class],
            [fn () => throw new HttpException('transfer closed', $req, $this->response(400)), 0, APIStatusException::class],
            [fn () => throw new HttpException('transfer closed', $req, $this->response(200)->withHeader('x-should-retry', 'false')), 0, APIConnectionException::class],
        ];

        foreach ($cases as [$send, $retries, $exception]) {
            [$client] = $this->buildClient();
            $middleware = static fn (RequestInterface $request, \Closure $next, RequestOptions $options) => $client->sendWithRetries($options, $send);

            try {
                $client->request('POST', '/', options: ['middleware' => [$middleware]]);
                $this->fail("should raise {$exception}");
            } catch (\Exception $e) {
                $this->assertInstanceOf($exception, $e);
                $this->assertCount($retries, $client->sleeps);
            }
        }
    }

    #[Test]
    public function testEveryAttemptHasTheQualifiers(): void
    {
        [$client, $transporter] = $this->buildClient();
        $transporter->addResponse($this->response(503));
        $transporter->addResponse($this->response(503));
        $transporter->addResponse($this->response(200));

        $client->request('GET', '/', options: RequestOptions::parse()->withQualifiers(['variant' => 'b']));

        $this->assertSame([['variant' => 'b'], ['variant' => 'b']], $client->qualifiers);
    }

    #[Test]
    public function testRetriesEachRetryableStatus(): void
    {
        foreach ([408, 409, 429, 500, 503, 599] as $status) {
            [$client, $transporter] = $this->buildClient();
            $transporter->addResponse($this->response($status));
            $transporter->addResponse($this->response(200));

            $client->request('GET', '/');

            $this->assertCount(2, $transporter->getRequests(), "status {$status}");
            $this->assertCount(1, $client->sleeps, "status {$status}");
        }
    }

    #[Test]
    public function testDoesNotRetryNonRetryableStatus(): void
    {
        foreach ([400, 401, 403, 404, 422] as $status) {
            [$client, $transporter] = $this->buildClient();
            $transporter->addResponse($this->response($status));
            $transporter->addResponse($this->response(200));

            try {
                $client->request('GET', '/');
                $this->fail("status {$status} should raise");
            } catch (APIStatusException $e) {
                $this->assertSame($status, $e->status);
            }

            $this->assertCount(1, $transporter->getRequests(), "status {$status}");
            $this->assertSame([], $client->sleeps);
        }
    }

    #[Test]
    public function testEmptyOrNonJsonErrorBodyStillRaisesStatusException(): void
    {
        foreach (['' => null, 'upstream timeout' => 'upstream timeout', '{"error":"conflict"}' => ['error' => 'conflict']] as $raw => $body) {
            [$client, $transporter] = $this->buildClient(maxRetries: 0);
            $transporter->addResponse(
                Psr17FactoryDiscovery::findResponseFactory()->createResponse(409)
                    ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream((string) $raw))
            );

            try {
                $client->request('GET', '/');
                $this->fail("body '{$raw}' should raise");
            } catch (APIStatusException $e) {
                $this->assertSame(409, $e->status, "body '{$raw}'");
                $this->assertSame($body, $e->body, "body '{$raw}'");
                $this->assertStringContainsString('409', $e->getMessage(), "body '{$raw}'");
            }
        }
    }

    #[Test]
    public function testNonSeekableErrorBodyIsDecodedOnce(): void
    {
        // A streamed error body cannot be rewound, so a second read would yield an empty body.
        [$client, $transporter] = $this->buildClient(maxRetries: 0);
        $transporter->addResponse(
            Psr17FactoryDiscovery::findResponseFactory()->createResponse(400)
                ->withBody(new NoSeekStream(Psr17FactoryDiscovery::findStreamFactory()->createStream('{"error":"bad"}')))
        );

        try {
            $client->request('GET', '/');
            $this->fail('should raise');
        } catch (APIStatusException $e) {
            $this->assertSame(400, $e->status);
            $this->assertSame(['error' => 'bad'], $e->body);
            $this->assertMatchesRegularExpression('/"error": ?"bad"/', $e->getMessage());
        }
    }

    #[Test]
    public function testStopsAfterMaxRetries(): void
    {
        [$client, $transporter] = $this->buildClient(maxRetries: 2);
        for ($i = 0; $i < 4; ++$i) {
            $transporter->addResponse($this->response(500));
        }

        try {
            $client->request('GET', '/');
            $this->fail('should raise after exhausting retries');
        } catch (APIStatusException $e) {
            $this->assertSame(500, $e->status);
        }

        $requests = $transporter->getRequests();
        $this->assertCount(3, $requests);
        // Some generated SDKs omit the X-Stainless-Retry-Count header entirely.
        if ($requests[0]->hasHeader('x-stainless-retry-count')) {
            $this->assertSame(['0', '1', '2'], array_map(static fn ($r) => $r->getHeaderLine('x-stainless-retry-count'), $requests));
        }
        $this->assertCount(2, $client->sleeps);
    }

    #[Test]
    public function testMaxRetriesZeroDisablesRetries(): void
    {
        [$client, $transporter] = $this->buildClient(maxRetries: 0);
        $transporter->addResponse($this->response(429));
        $transporter->addResponse($this->response(200));

        $this->expectException(APIStatusException::class);

        try {
            $client->request('GET', '/');
        } finally {
            $this->assertCount(1, $transporter->getRequests());
        }
    }

    #[Test]
    public function testRetriesConnectionErrors(): void
    {
        [$client, $transporter] = $this->buildClient();
        $req = Psr17FactoryDiscovery::findRequestFactory()->createRequest('GET', 'http://localhost');
        $transporter->addException(new NetworkException('connection reset by peer', $req));
        $transporter->addException(new RequestException('transfer closed with outstanding read data remaining', $req));
        $transporter->addResponse($this->response(200));

        $client->request('GET', '/');

        $this->assertCount(3, $transporter->getRequests());
        $this->assertCount(2, $client->sleeps);
    }

    #[Test]
    public function testConnectionErrorSurfacesAfterMaxRetries(): void
    {
        [$client, $transporter] = $this->buildClient(maxRetries: 1);
        $req = Psr17FactoryDiscovery::findRequestFactory()->createRequest('GET', 'http://localhost');
        $boom = new NetworkException('connection refused', $req);
        $transporter->setDefaultException($boom);

        try {
            $client->request('GET', '/');
            $this->fail('should raise APIConnectionException');
        } catch (APIConnectionException $e) {
            $this->assertSame($boom, $e->getPrevious());
        }

        $this->assertCount(2, $transporter->getRequests());
        $this->assertCount(1, $client->sleeps);
    }

    #[Test]
    public function testDroppedBodyIsRetriedUnlessToldNotTo(): void
    {
        $req = Psr17FactoryDiscovery::findRequestFactory()->createRequest('GET', 'http://localhost');

        [$client, $transporter] = $this->buildClient();
        $transporter->addException(new HttpException('transfer closed with outstanding read data remaining', $req, $this->response(200)));
        $transporter->addResponse($this->response(200));

        $client->request('GET', '/');
        $this->assertCount(2, $transporter->getRequests());

        [$client, $transporter] = $this->buildClient();
        $transporter->addException(new HttpException('transfer closed with outstanding read data remaining', $req, $this->response(200)->withHeader('x-should-retry', 'false')));
        $transporter->addResponse($this->response(200));

        try {
            $client->request('GET', '/');
            $this->fail('a dropped body after x-should-retry: false must not be retried');
        } catch (APIConnectionException) {
        }
        $this->assertCount(1, $transporter->getRequests());
        $this->assertSame([], $client->sleeps);
    }

    #[Test]
    public function testErrorWithDroppedBodyKeepsItsStatus(): void
    {
        $req = Psr17FactoryDiscovery::findRequestFactory()->createRequest('GET', 'http://localhost');
        $dropped = new HttpException('transfer closed with outstanding read data remaining', $req, $this->response(400));
        $unreadable = FnStream::decorate(Utils::streamFor('abc'), [
            '__toString' => static fn () => throw new \RuntimeException('Unable to read from stream'),
        ]);

        foreach ([$dropped, $this->response(400)->withBody($unreadable)] as $result) {
            [$client, $transporter] = $this->buildClient();
            $result instanceof HttpException ? $transporter->addException($result) : $transporter->addResponse($result);
            $thrown = null;

            try {
                $client->request('GET', '/');
            } catch (\Exception $e) {
                $thrown = $e;
            }

            $this->assertInstanceOf(APIStatusException::class, $thrown);
            $this->assertSame(400, $thrown->status);
            $this->assertCount(1, $transporter->getRequests());
        }
    }

    #[Test]
    public function testRefusedTokenRequestIsNotTheStatusOfTheCall(): void
    {
        $tokenRequest = Psr17FactoryDiscovery::findRequestFactory()->createRequest('POST', 'http://localhost/token');
        $refused = new ClientException('invalid_grant', $tokenRequest, $this->response(400));

        [$client, $transporter] = $this->buildClient(maxRetries: 0);
        $transporter->addException($refused);

        try {
            $client->request('GET', '/');
            $this->fail('should raise APIConnectionException');
        } catch (APIConnectionException $e) {
            $this->assertSame($refused, $e->getPrevious());
        }
    }

    #[Test]
    public function testShouldRetryHeaderOverridesStatus(): void
    {
        [$client, $transporter] = $this->buildClient();
        $transporter->addResponse($this->response(400)->withHeader('x-should-retry', 'true'));
        $transporter->addResponse($this->response(200));

        $client->request('GET', '/');
        $this->assertCount(2, $transporter->getRequests());

        [$client, $transporter] = $this->buildClient();
        $transporter->addResponse($this->response(500)->withHeader('x-should-retry', 'false'));
        $transporter->addResponse($this->response(200));

        try {
            $client->request('GET', '/');
            $this->fail('x-should-retry: false must not be retried');
        } catch (APIStatusException $e) {
            $this->assertSame(500, $e->status);
        }
        $this->assertCount(1, $transporter->getRequests());
        $this->assertSame([], $client->sleeps);
    }

    #[Test]
    public function testRetryAfterHeaders(): void
    {
        [$client] = $this->buildClient(initialRetryDelay: 0.5, maxRetryDelay: 8.0);

        // retry-after-ms takes precedence and is in milliseconds
        $rsp = $this->response(429)->withHeader('retry-after-ms', '1500')->withHeader('retry-after', '3');
        $this->assertSame(1.5, $client->delay(0, $rsp));

        // numeric retry-after is in seconds (floats tolerated) and is honored as sent, however large
        $this->assertSame(2.0, $client->delay(0, $this->response(429)->withHeader('retry-after', '2')));
        $this->assertSame(0.25, $client->delay(0, $this->response(429)->withHeader('retry-after', '0.25')));
        $this->assertSame(60.0, $client->delay(0, $this->response(429)->withHeader('retry-after', '60')));
        $this->assertSame(120.0, $client->delay(0, $this->response(429)->withHeader('retry-after', '120')));
        $this->assertSame(120000.0, $client->delay(0, $this->response(429)->withHeader('retry-after', '120000')));
        $this->assertSame(60.001, $client->delay(0, $this->response(429)->withHeader('retry-after-ms', '60001')));
        $this->assertSame(300.0, $client->delay(0, $this->response(429)->withHeader('retry-after-ms', '300000')));

        // an HTTP-date retry-after in the future waits until then
        $future = gmdate('D, d M Y H:i:s', time() + 30).' GMT';
        $delay = $client->delay(0, $this->response(429)->withHeader('retry-after', $future));
        $this->assertGreaterThanOrEqual(28.0, $delay);
        $this->assertLessThanOrEqual(31.0, $delay);
        $farFuture = gmdate('D, d M Y H:i:s', time() + 600).' GMT';
        $delay = $client->delay(0, $this->response(429)->withHeader('retry-after', $farFuture));
        $this->assertGreaterThanOrEqual(598.0, $delay);
        $this->assertLessThanOrEqual(601.0, $delay);

        // past dates, zero, negative or unparseable values fall back to the computed backoff
        $past = gmdate('D, d M Y H:i:s', time() - 30).' GMT';
        foreach ([$past, '0', '-3', 'soon'] as $value) {
            $delay = $client->delay(0, $this->response(429)->withHeader('retry-after', $value));
            $this->assertGreaterThanOrEqual(0.375, $delay, "retry-after: {$value}");
            $this->assertLessThanOrEqual(0.5, $delay, "retry-after: {$value}");
        }
        foreach (['0', '-100'] as $value) {
            $delay = $client->delay(0, $this->response(429)->withHeader('retry-after-ms', $value));
            $this->assertGreaterThanOrEqual(0.375, $delay, "retry-after-ms: {$value}");
            $this->assertLessThanOrEqual(0.5, $delay, "retry-after-ms: {$value}");
        }
    }

    #[Test]
    public function testExponentialBackoffWithJitter(): void
    {
        [$client] = $this->buildClient(initialRetryDelay: 0.5, maxRetryDelay: 8.0);

        // delay = min(initialRetryDelay * 2^retryCount, maxRetryDelay) * jitter, with jitter in [0.75, 1.0]
        $expected = [
            0 => [0.375, 0.5],
            1 => [0.75, 1.0],
            2 => [1.5, 2.0],
            3 => [3.0, 4.0],
            4 => [6.0, 8.0],
            5 => [6.0, 8.0],
            10 => [6.0, 8.0],
        ];
        foreach ($expected as $retryCount => [$min, $max]) {
            for ($i = 0; $i < 20; ++$i) {
                $delay = $client->delay($retryCount, null);
                $this->assertGreaterThanOrEqual($min, $delay, "retryCount {$retryCount}");
                $this->assertLessThanOrEqual($max, $delay, "retryCount {$retryCount}");
            }
        }
    }

    #[Test]
    public function testClosesResponseBodyBeforeRetrying(): void
    {
        [$client, $transporter] = $this->buildClient();
        $first = $this->response(503);
        $transporter->addResponse($first);
        $transporter->addResponse($this->response(200));

        $client->request('GET', '/');

        $this->assertCount(2, $transporter->getRequests());
        $this->assertFalse($first->getBody()->isReadable());
    }

    #[Test]
    public function testStreamingErrorStatusIsNotRetriedAsConnectionError(): void
    {
        foreach ([400, 401, 403, 404, 422] as $status) {
            [$guzzle, $queue] = $this->guzzleClient([$this->response($status), $this->response(200)]);
            [$client] = $this->buildClient(streamingTransporter: new StreamingHttpClient($guzzle));

            try {
                $client->request('POST', '/', headers: ['Accept' => 'text/event-stream']);
                $this->fail("streamed status {$status} should raise");
            } catch (APIStatusException $e) {
                $this->assertSame($status, $e->status);
            }

            // One attempt: only the error response was consumed.
            $this->assertCount(1, $queue, "streamed status {$status}");
            $this->assertSame([], $client->sleeps, "streamed status {$status}");
        }
    }

    #[Test]
    public function testStreamingRetryableStatusIsRetried(): void
    {
        [$guzzle, $queue] = $this->guzzleClient([$this->response(503), $this->response(200)]);
        [$client] = $this->buildClient(streamingTransporter: new StreamingHttpClient($guzzle));

        $client->request('POST', '/', headers: ['Accept' => 'text/event-stream']);

        $this->assertCount(0, $queue);
        $this->assertCount(1, $client->sleeps);
    }

    #[Test]
    public function testRetriedMultipartUploadStaysWellFormed(): void
    {
        [$client, $transporter] = $this->buildClient();
        $transporter->addResponse($this->response(503));
        $transporter->addResponse($this->response(200));

        $file = fopen('php://temp', 'r+');
        assert(false !== $file);
        fwrite($file, 'hello,world');
        rewind($file);

        $client->request(
            'POST',
            '/files',
            headers: ['Content-Type' => 'multipart/form-data'],
            body: ['purpose' => 'test', 'file' => FileParam::fromResource($file, filename: 'data.csv', contentType: 'text/csv')],
        );

        $requests = $transporter->getRequests();
        $this->assertCount(2, $requests);

        $boundaries = [];
        foreach ($requests as $i => $req) {
            $contentType = $req->getHeaderLine('Content-Type');
            $this->assertSame(1, preg_match_all('/boundary=/', $contentType), "attempt {$i}: {$contentType}");
            $this->assertSame(1, preg_match('/^multipart\/form-data; boundary=(\S+)$/', $contentType, $m), "attempt {$i}: {$contentType}");
            $boundaries[] = $boundary = $m[1];

            $body = (string) $req->getBody();
            $this->assertStringStartsWith("--{$boundary}\r\n", $body, "attempt {$i}");
            $this->assertStringEndsWith("--{$boundary}--\r\n", $body, "attempt {$i}");
            $this->assertStringContainsString("name=\"purpose\"\r\n", $body, "attempt {$i}");
            $this->assertStringContainsString("name=\"file\"; filename=\"data.csv\"\r\nContent-Type: text/csv\r\n\r\nhello,world\r\n", $body, "attempt {$i}");
        }
        $this->assertNotSame($boundaries[0], $boundaries[1]);
    }

    #[Test]
    public function testRetriedFilePartIsRereadFromWhereTheFirstAttemptStarted(): void
    {
        [$client, $transporter] = $this->buildClient();
        $transporter->addResponse($this->response(503));
        $transporter->addResponse($this->response(200));

        $file = fopen('php://temp', 'r+');
        assert(false !== $file);
        fwrite($file, 'hello,world');
        fseek($file, 6);

        $client->request(
            'POST',
            '/files',
            headers: ['Content-Type' => 'multipart/form-data'],
            body: ['file' => FileParam::fromResource($file, filename: 'data.csv', contentType: 'text/csv')],
        );

        $requests = $transporter->getRequests();
        $this->assertCount(2, $requests);
        foreach ($requests as $i => $req) {
            $this->assertStringContainsString("filename=\"data.csv\"\r\nContent-Type: text/csv\r\n\r\nworld\r\n", (string) $req->getBody(), "attempt {$i}");
        }
        $this->assertSame(6, ftell($file));
    }

    #[Test]
    public function testFilePartFromStreamWithoutUriHasEmptyFilename(): void
    {
        [$client, $transporter] = $this->buildClient();
        $transporter->addResponse($this->response(200));
        $resource = self::socketContaining('hello,world');

        try {
            $client->request('POST', '/files', headers: ['Content-Type' => 'multipart/form-data'], body: ['file' => FileParam::fromResource($resource)]);
        } finally {
            fclose($resource);
        }
        $this->assertStringContainsString("name=\"file\"; filename=\"\"\r\n", $transporter->sent[0]);
    }

    #[Test]
    public function testFilePartFromNonSeekableStreamIsSentOnce(): void
    {
        // A socket cannot be read twice, so the first attempt's outcome is final even though the status is retryable
        // and the request allows retries.
        $pipe = fn () => self::socketContaining('hello,world');

        [$client, $transporter] = $this->buildClient();
        $transporter->addResponse($this->response(503));
        $transporter->addResponse($this->response(200));
        $resource = $pipe();
        // Generated service methods pass the fields as an object, hand-written calls usually as an array; both are covered.
        $body = (object) ['purpose' => 'test', 'file' => FileParam::fromResource($resource, filename: 'data.csv', contentType: 'text/csv')];

        try {
            $client->request('POST', '/files', headers: ['Content-Type' => 'multipart/form-data'], body: $body, options: ['maxRetries' => 5]);
            $this->fail('a file part read from a non-seekable stream must not be retried');
        } catch (APIStatusException $e) {
            $this->assertSame(503, $e->status);
        } finally {
            fclose($resource);
        }
        $this->assertCount(1, $transporter->sent);
        $this->assertStringContainsString("filename=\"data.csv\"\r\nContent-Type: text/csv\r\n\r\nhello,world\r\n", $transporter->sent[0]);
        $this->assertSame([], $client->sleeps);

        [$client, $transporter] = $this->buildClient();
        $transporter->addException(new NetworkException('connection reset by peer', Psr17FactoryDiscovery::findRequestFactory()->createRequest('POST', '/')));
        $transporter->addResponse($this->response(200));
        $resource = $pipe();
        $body = ['purpose' => 'test', 'file' => FileParam::fromResource($resource, filename: 'data.csv', contentType: 'text/csv')];

        try {
            $client->request('POST', '/files', headers: ['Content-Type' => 'multipart/form-data'], body: $body);
            $this->fail('a file part read from a non-seekable stream must not be retried');
        } catch (APIConnectionException) {
        } finally {
            fclose($resource);
        }
        $this->assertCount(1, $transporter->sent);
        $this->assertSame([], $client->sleeps);
    }

    #[Test]
    public function testRetrySendsStreamBodyFromTheStart(): void
    {
        $resource = fopen('php://temp', 'r+');
        assert(false !== $resource);
        fwrite($resource, 'payload');
        rewind($resource);

        foreach (['stream' => Psr17FactoryDiscovery::findStreamFactory()->createStream('payload'), 'resource' => $resource] as $kind => $body) {
            [$client, $transporter] = $this->buildClient();
            $transporter->addException(new NetworkException('connection reset by peer', Psr17FactoryDiscovery::findRequestFactory()->createRequest('POST', '/')));
            $transporter->addResponse($this->response(503));
            $transporter->addResponse($this->response(200));

            $client->request('POST', '/files', headers: ['Content-Type' => 'application/octet-stream'], body: $body);

            $this->assertSame(['payload', 'payload', 'payload'], $transporter->sent, $kind);
        }
    }

    #[Test]
    public function testConsumedNonSeekableBodyIsNotRetried(): void
    {
        $body = fn () => new NoSeekStream(Psr17FactoryDiscovery::findStreamFactory()->createStream('payload'));

        [$client, $transporter] = $this->buildClient();
        $transporter->addResponse($this->response(503));
        $transporter->addResponse($this->response(200));

        try {
            $client->request('POST', '/files', headers: ['Content-Type' => 'application/octet-stream'], body: $body());
            $this->fail('a drained body that cannot be rewound must not be retried');
        } catch (APIStatusException $e) {
            $this->assertSame(503, $e->status);
        }
        $this->assertSame(['payload'], $transporter->sent);
        $this->assertSame([], $client->sleeps);

        [$client, $transporter] = $this->buildClient();
        $transporter->addException(new NetworkException('connection reset by peer', Psr17FactoryDiscovery::findRequestFactory()->createRequest('POST', '/')));
        $transporter->addResponse($this->response(200));

        try {
            $client->request('POST', '/files', headers: ['Content-Type' => 'application/octet-stream'], body: $body());
            $this->fail('a drained body that cannot be rewound must not be retried');
        } catch (APIConnectionException) {
        }
        $this->assertSame(['payload'], $transporter->sent);
        $this->assertSame([], $client->sleeps);
    }

    /**
     * A read-only stream that cannot seek, already holding the given bytes.
     *
     * @return resource
     */
    private static function socketContaining(string $contents): mixed
    {
        $pair = stream_socket_pair(STREAM_PF_UNIX, STREAM_SOCK_STREAM, STREAM_IPPROTO_IP);
        assert(false !== $pair);
        [$reader, $writer] = $pair;
        fwrite($writer, $contents);
        fclose($writer);

        return $reader;
    }

    /**
     * @return array{RetryTestClient, BodyReadingMockClient}
     */
    private function buildClient(int $maxRetries = 2, float $initialRetryDelay = 0.5, float $maxRetryDelay = 8.0, ?ClientInterface $streamingTransporter = null): array
    {
        $transporter = new BodyReadingMockClient;

        $options = RequestOptions::with(
            maxRetries: $maxRetries,
            initialRetryDelay: $initialRetryDelay,
            maxRetryDelay: $maxRetryDelay,
            transporter: $transporter,
            streamingTransporter: $streamingTransporter,
            uriFactory: Psr17FactoryDiscovery::findUriFactory(),
            requestFactory: Psr17FactoryDiscovery::findRequestFactory(),
            streamFactory: Psr17FactoryDiscovery::findStreamFactory(),
        );

        $client = new RetryTestClient(headers: [], baseUrl: 'http://localhost', options: $options);

        return [$client, $transporter];
    }

    /**
     * A Guzzle client (what the SDK's default streaming transport wraps) with its stock middleware
     * stack, answering from a queue of canned responses; what is left in the queue tells how many
     * attempts were made.
     *
     * @param list<ResponseInterface> $responses
     *
     * @return array{GuzzleClient, MockHandler}
     */
    private function guzzleClient(array $responses): array
    {
        $queue = new MockHandler($responses);

        return [new GuzzleClient(['handler' => HandlerStack::create($queue)]), $queue];
    }

    private function response(int $status): ResponseInterface
    {
        return Psr17FactoryDiscovery::findResponseFactory()->createResponse($status)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream('{}'))
        ;
    }
}
