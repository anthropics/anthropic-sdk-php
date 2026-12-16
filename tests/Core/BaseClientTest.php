<?php

namespace Tests\Core;

use Anthropic\Core\BaseClient;
use Anthropic\Core\Exceptions\APIConnectionException;
use Anthropic\Core\Exceptions\APIStatusException;
use Anthropic\Core\Exceptions\RetryableException;
use Anthropic\Middleware;
use Anthropic\RequestOptions;
use Http\Client\Exception\NetworkException;
use Http\Client\Exception\TransferException;
use Http\Discovery\Psr17FactoryDiscovery;
use Http\Mock\Client as MockClient;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * @internal
 *
 * @coversNothing
 *
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
#[CoversNothing]
class BaseClientTest extends TestCase
{
    #[Test]
    public function testExtraBodyParamsMergeIntoBody(): void
    {
        [$client, $transporter] = $this->buildClient();

        $client->request(
            'POST',
            '/',
            headers: ['Content-Type' => 'application/json'],
            body: (object) ['a' => 1, 'b' => 1],
            options: ['extraBodyParams' => ['b' => 2]],
        );

        // A body with no fields set is still a map: the extras are not dropped.
        $client->request(
            'POST',
            '/',
            headers: ['Content-Type' => 'application/json'],
            body: (object) [],
            options: ['extraBodyParams' => ['b' => 2]],
        );

        [$full, $empty] = $transporter->getRequests();
        $this->assertSame(['a' => 1, 'b' => 2], json_decode((string) $full->getBody(), associative: true));
        $this->assertSame(['b' => 2], json_decode((string) $empty->getBody(), associative: true));
    }

    #[Test]
    public function testBinaryResponseKeepsItsBytesWhateverTheContentType(): void
    {
        foreach (['application/json', 'application/x-ndjson', 'text/event-stream', 'application/octet-stream'] as $contentType) {
            [$client] = $this->buildClient(contentType: $contentType);

            $this->assertSame('{}', $client->request('GET', '/', convert: 'binary')->parse(), $contentType);
        }
    }

    #[Test]
    public function testRequestOptionsOnlyOverrideWhatTheySet(): void
    {
        [$client, $transporter] = $this->buildClient(['maxRetries' => 3, 'maxRetryDelay' => 0.0], status: 500);

        try {
            $client->request('GET', '/', options: RequestOptions::with(extraHeaders: ['X-Custom' => '1']));
            $this->fail('expected an APIStatusException');
        } catch (APIStatusException) {
        }
        // client-level maxRetries survives request options that leave it unset
        $this->assertCount(4, $transporter->getRequests());

        [$client, $transporter] = $this->buildClient(['maxRetries' => 3, 'maxRetryDelay' => 0.0], status: 500);

        try {
            $client->request('GET', '/', options: ['maxRetries' => 0]);
            $this->fail('expected an APIStatusException');
        } catch (APIStatusException) {
        }
        $this->assertCount(1, $transporter->getRequests());
    }

    #[Test]
    public function testClientHeadersAreSentWithTheHeadersOfACall(): void
    {
        [$client, $transporter] = $this->buildClient(['extraHeaders' => ['X-Client' => 'client', 'X-Both' => 'client', 'X-Removed' => 'client', 'X-Unset' => null]]);

        $client->request('GET', '/', options: ['extraHeaders' => ['x-both' => 'call', 'X-Call' => 'call', 'X-Removed' => null]]);

        $request = $transporter->getLastRequest();
        $this->assertInstanceOf(RequestInterface::class, $request);
        $this->assertSame(['client', 'call', 'call', '', ''], array_map($request->getHeaderLine(...), ['X-Client', 'X-Both', 'X-Call', 'X-Removed', 'X-Unset']));

        $client->request('GET', '/', headers: ['x-both' => 'method']);

        $request = $transporter->getLastRequest();
        $this->assertInstanceOf(RequestInterface::class, $request);
        $this->assertSame('client', $request->getHeaderLine('X-Both'));
    }

    #[Test]
    #[DataProvider('outcomes')]
    public function testErrorsAndResponsesNameTheRequestThatWasSent(MockClient $transporter): void
    {
        [, , $requestOptions] = $this->buildClient(['maxRetries' => 0, 'transporter' => $transporter]);
        $client = new class(headers: [], baseUrl: 'http://localhost', options: $requestOptions) extends BaseClient {
            protected function transformRequest(RequestInterface $request): RequestInterface
            {
                return $request
                    ->withMethod('PUT')
                    ->withUri($request->getUri()->withScheme('https')->withHost('example.com')->withPort(8443)->withPath('/sent')->withQuery('signature=secret'))
                    ->withHeader('Authorization', 'Bearer secret')
                ;
            }
        };

        try {
            $request = $client->request('POST', '/built', query: ['a' => 'b'])->getRequest();
        } catch (APIConnectionException|APIStatusException $e) {
            $request = $e->request;
        }

        $this->assertSame('PUT https://example.com:8443/sent?a=b', $request->getMethod().' '.$request->getUri());
        $this->assertFalse($request->hasHeader('Authorization'));
    }

    /**
     * @return iterable<string, array{MockClient}>
     */
    public static function outcomes(): iterable
    {
        $failing = new MockClient;
        $failing->addResponse(Psr17FactoryDiscovery::findResponseFactory()->createResponse(400));

        yield 'status error' => [$failing];

        $refusing = new MockClient;
        $refusing->addException(new NetworkException('connection refused', Psr17FactoryDiscovery::findRequestFactory()->createRequest('GET', '/')));

        yield 'connection error' => [$refusing];

        yield 'response' => [new MockClient];
    }

    #[Test]
    public function testTransformRequestRunsOnEveryAttemptWithTheFinalRequest(): void
    {
        [, $transporter, $requestOptions] = $this->buildClient(['maxRetries' => 2, 'maxRetryDelay' => 0.0], status: 500);

        $client = new class(headers: ['Content-Type' => 'application/json'], baseUrl: 'http://localhost', options: $requestOptions) extends BaseClient {
            /** @var list<string> */
            public array $seenBodies = [];

            protected function transformRequest(RequestInterface $request): RequestInterface
            {
                $this->seenBodies[] = (string) $request->getBody();

                return $request->withHeader('X-Attempt', (string) count($this->seenBodies));
            }
        };

        try {
            $client->request('POST', '/', body: ['a' => 1]);
            $this->fail('expected an APIStatusException');
        } catch (APIStatusException) {
        }

        $this->assertSame(['{"a":1}', '{"a":1}', '{"a":1}'], $client->seenBodies);
        $this->assertSame(['1', '2', '3'], array_map(static fn ($r) => $r->getHeaderLine('X-Attempt'), $transporter->getRequests()));
    }

    #[Test]
    public function testMiddlewareRunsAroundEverySend(): void
    {
        /** @var \ArrayObject<int,string> $events */
        $events = new \ArrayObject;
        $callable = static function (RequestInterface $request, \Closure $callNext) use ($events): ResponseInterface {
            /** @var \Closure(RequestInterface): ResponseInterface $callNext */
            $response = $callNext($request->withHeader('X-Client', 'yes'));
            $events->append("client saw {$response->getStatusCode()}");

            return $callNext($request);
        };
        $class = new class($events) implements Middleware {
            /** @param \ArrayObject<int,string> $events */
            public function __construct(private \ArrayObject $events) {}

            public function handle(RequestInterface $request, \Closure $callNext, ?RequestOptions $options = null): ResponseInterface
            {
                $this->events->append("call has '{$request->getHeaderLine('X-Client')}', signature '{$request->getHeaderLine('X-Signature')}', {$options?->maxRetries} retries");

                return $callNext($request);
            }
        };
        [, $transporter, $requestOptions] = $this->buildClient(['maxRetries' => 0, 'middleware' => [$callable]], status: 400);
        $client = new class(headers: ['Content-Type' => 'application/json'], baseUrl: 'http://localhost', options: $requestOptions) extends BaseClient {
            protected function transformRequest(RequestInterface $request): RequestInterface
            {
                return $request->withHeader('X-Signature', $request->getBody()->getContents());
            }
        };

        try {
            $client->request('POST', '/', body: ['a' => 1], options: ['middleware' => [$class]]);
            $this->fail('expected an APIStatusException');
        } catch (APIStatusException) {
        }

        $this->assertSame(["call has 'yes', signature '', 0 retries", 'client saw 400', "call has '', signature '', 0 retries"], $events->getArrayCopy());
        $this->assertSame(['{"a":1}', '{"a":1}'], array_map(static fn ($r) => $r->getHeaderLine('X-Signature'), $transporter->getRequests()));
    }

    #[Test]
    public function testRetryableExceptionFromMiddlewareIsRetriedThenThrown(): void
    {
        $middleware = new class() implements Middleware {
            private int $attempts = 0;

            public function handle(RequestInterface $request, \Closure $callNext): ResponseInterface
            {
                return 3 === ++$this->attempts ? $callNext($request) : throw new RetryableException("attempt {$this->attempts}");
            }
        };
        [$client, $transporter] = $this->buildClient(['maxRetries' => 2, 'maxRetryDelay' => 0.0, 'middleware' => [$middleware]]);

        $client->request('GET', '/');
        $this->assertCount(1, $transporter->getRequests());

        try {
            $client->request('GET', '/');
            $this->fail('expected a RetryableException');
        } catch (RetryableException $e) {
            $this->assertStringEndsWith('attempt 6', $e->getMessage());
        }
    }

    #[Test]
    public function testClientFramesOfAMiddlewareExceptionOmitCredentials(): void
    {
        $middleware = new class() implements Middleware {
            public function handle(RequestInterface $request, \Closure $callNext): ResponseInterface
            {
                throw new \LogicException;
            }
        };
        [, , $options] = $this->buildClient();
        $client = new class(headers: ['Authorization' => 'my-secret-key'], baseUrl: 'http://localhost', options: $options) extends BaseClient {};

        foreach ([$middleware, $middleware->handle(...)] as $item) {
            ini_set('zend.exception_ignore_args', '0');

            try {
                $client->request('GET', '/things', options: ['middleware' => [$item]]);
                $this->fail('expected a LogicException');
            } catch (\LogicException $e) {
                $frames = var_export(array_filter($e->getTrace(), static fn (array $frame) => BaseClient::class === ($frame['class'] ?? null)), true);
                $this->assertStringContainsString('/things', $frames);
                $this->assertStringNotContainsString('my-secret-key', $frames);
                $this->assertStringNotContainsString(\WeakReference::class, $frames, 'a dumper can follow one to the client');
            } finally {
                ini_restore('zend.exception_ignore_args');
            }
        }
    }

    #[Test]
    #[DataProvider('failedConnections')]
    public function testConnectionErrorMessageNamesTheHostAndTheCause(string $baseUrl, \Exception $thrown, string $message): void
    {
        [, $transporter, $requestOptions] = $this->buildClient(['maxRetries' => 0]);
        $transporter->addException($thrown);
        $client = new class(headers: [], baseUrl: $baseUrl, options: $requestOptions) extends BaseClient {};

        try {
            $client->request('GET', '/');
            $this->fail('expected an APIConnectionException');
        } catch (APIConnectionException $e) {
            $this->assertStringEndsWith(PHP_EOL.$message, $e->getMessage());
        }
    }

    /**
     * @return iterable<string, array{string, \Exception, string}>
     */
    public static function failedConnections(): iterable
    {
        $request = Psr17FactoryDiscovery::findRequestFactory()->createRequest('GET', 'https://example.com');
        $refused = new NetworkException('connection refused', $request);
        $invalidHeader = 'invalid header "Authorization: Bearer my-token"';

        yield 'host and port' => ['http://localhost:8080', $refused, 'Connection to localhost:8080 failed: connection refused'];

        yield 'no host' => ['example.com', $refused, 'Connection failed: connection refused'];

        yield 'another exception inside a network failure' => [
            'https://example.com',
            new NetworkException('connection refused', $request, new \RuntimeException($invalidHeader)),
            'Connection to example.com failed: connection refused',
        ];

        yield 'network failure inside another exception' => [
            'https://example.com',
            new TransferException($invalidHeader, previous: $refused),
            'Connection to example.com failed: '.TransferException::class,
        ];

        foreach ([
            'the url that was sent' => 'connection refused for "https://user:hunter2@example.com/"',
            'a proxy url, # in the password' => "Unsupported proxy syntax in 'http://user:pa#ss@proxy.example.com:8080': Port number was not a decimal number between 0 and 65535",
            'a proxy url, / in the password' => "Unsupported proxy syntax in 'http://user:pa/ss@proxy.example.com:8080': Port number was not a decimal number between 0 and 65535",
            'a proxy url, @ in the password' => "Unsupported proxy syntax in 'http://user:pa@ss@proxy.example.com:8080': Bad hostname",
            'a proxy url, space in the password' => "Unsupported proxy syntax in 'http://user:pa ss@proxy.example.com:8080': Malformed input to a URL function",
            'a proxy url with no scheme' => "Unsupported proxy syntax in 'user:pa#ss@proxy.example.com:8080': Port number was not a decimal number between 0 and 65535 for \"https://example.com/\"",
            'a proxy url with no scheme and no password' => "Unsupported proxy syntax in 'tok en@proxy.example.com:8080': Malformed input to a URL function for \"https://example.com/\"",
        ] as $where => $text) {
            yield "credentials in {$where}" => ['https://example.com', new NetworkException($text, $request), 'Connection to example.com failed: '.NetworkException::class];
        }

        yield 'an email address' => [
            'https://example.com',
            new NetworkException('certificate of admin@example.com has expired', $request),
            'Connection to example.com failed: '.NetworkException::class,
        ];
    }

    #[Test]
    public function testConnectionErrorKeepsTheMessageItIsGiven(): void
    {
        $request = Psr17FactoryDiscovery::findRequestFactory()->createRequest('GET', 'https://example.com');
        $redirected = new APIConnectionException($request, previous: new \RuntimeException('connection refused'), message: 'Maximum redirects exceeded');

        $this->assertStringEndsWith(PHP_EOL.'Maximum redirects exceeded', $redirected->getMessage());
        $this->assertStringEndsWith(PHP_EOL, (new APIConnectionException($request))->getMessage());
    }

    /**
     * @param RequestOpts $options client-level request options
     *
     * @return array{BaseClient, MockClient, RequestOptions}
     */
    private function buildClient(RequestOptions|array|null $options = null, int $status = 200, string $contentType = 'application/json'): array
    {
        $transporter = new MockClient;
        $responseFactory = Psr17FactoryDiscovery::findResponseFactory();
        $streamFactory = Psr17FactoryDiscovery::findStreamFactory();
        // One fresh response per attempt: the retry loop closes a failed
        // response's body, so a shared default response would come back detached.
        for ($i = 0; $i < 8; ++$i) {
            $transporter->addResponse(
                $responseFactory->createResponse($status)
                    ->withHeader('Content-Type', $contentType)
                    ->withBody($streamFactory->createStream('{}')),
            );
        }

        $requestOptions = RequestOptions::parse(
            RequestOptions::with(
                transporter: $transporter,
                uriFactory: Psr17FactoryDiscovery::findUriFactory(),
                requestFactory: Psr17FactoryDiscovery::findRequestFactory(),
                streamFactory: $streamFactory,
            ),
            $options,
        );

        $client = new class(headers: [], baseUrl: 'http://localhost', options: $requestOptions) extends BaseClient {};

        return [$client, $transporter, $requestOptions];
    }
}
