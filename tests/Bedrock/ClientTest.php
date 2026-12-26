<?php

namespace Tests\Bedrock;

use Anthropic\Bedrock\BedrockMiddleware;
use Anthropic\Bedrock\Client;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\APIConnectionException;
use Anthropic\Core\Exceptions\APIStatusException;
use Anthropic\Core\Util;
use Anthropic\RequestOptions;
use Anthropic\Services\Beta\Bedrock\BedrockAgentsService;
use Anthropic\Services\Beta\BedrockService;
use Anthropic\Services\Beta\FilesService;
use Anthropic\Services\BetaService;
use GuzzleHttp\Psr7\FnStream;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;
use Http\Discovery\Psr17FactoryDiscovery;
use Http\Mock\Client as MockClient;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\StreamInterface;

/**
 * @internal
 */
#[CoversNothing]
final class ClientTest extends TestCase
{
    private MockClient $transporter;

    protected function setUp(): void
    {
        parent::setUp();

        $this->transporter = new MockClient;

        $mockResponse = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse()
            ->withStatus(200)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode([], flags: Util::JSON_ENCODE_FLAGS) ?: ''))
        ;

        $this->transporter->setDefaultResponse($mockResponse);
    }

    public function testApiKeyAuthWithExplicitFactory(): void
    {
        $client = Client::withApiKey(
            apiKey: 'test-bedrock-api-key',
            region: 'us-east-1',
            requestOptions: ['transporter' => $this->transporter],
        );

        $client->messages->create(
            maxTokens: 1024,
            messages: [['content' => 'Hello', 'role' => 'user']],
            model: 'anthropic.claude-3-5-sonnet-20241022-v2:0',
        );

        $request = $this->getLastRequest();

        $this->assertSame('', $request->getHeaderLine('x-api-key'));
        $this->assertSame('Bearer test-bedrock-api-key', $request->getHeaderLine('authorization'));
        $this->assertSame('', $request->getHeaderLine('x-amz-date'));
        $this->assertSame('bedrock-runtime.us-east-1.amazonaws.com', $request->getUri()->getHost());
        $this->assertSame('/model/anthropic.claude-3-5-sonnet-20241022-v2:0/invoke', $request->getUri()->getPath());

        $body = json_decode((string) $request->getBody(), associative: true, flags: JSON_THROW_ON_ERROR);

        $this->assertIsArray($body);

        $this->assertSame(\Anthropic\Client::ANTHROPIC_API_VERSION, $body['anthropic_version']);
        $this->assertSame(1024, $body['max_tokens']);
        $this->assertSame([['content' => 'Hello', 'role' => 'user']], $body['messages']);
        $this->assertArrayNotHasKey('model', $body);
        $this->assertArrayNotHasKey('stream', $body);
    }

    public function testOnlyAnSdkMethodIsRefusedForAnEndpointThatBedrockLacks(): void
    {
        $client = Client::withApiKey('key', region: 'us-east-1', requestOptions: ['transporter' => $this->transporter]);

        try {
            $client->messages->batches->list();
            $this->fail('expected the call to be refused');
        } catch (AnthropicException $e) {
            $this->assertStringContainsString('is not available via Bedrock', $e->getMessage());
        }
        $this->assertSame([], $this->transporter->getRequests());

        foreach (['v1/messages/batches', '/v1/models', 'v1/widgets'] as $path) {
            $client->request(method: 'get', path: $path);
            $this->assertSame('https://bedrock-runtime.us-east-1.amazonaws.com/'.ltrim($path, '/'), (string) $this->getLastRequest()->getUri());
        }
    }

    public function testApiKeyAuthFromEnvironment(): void
    {
        $originalApiKey = Util::getenv('AWS_BEARER_TOKEN_BEDROCK');

        putenv('AWS_BEARER_TOKEN_BEDROCK=test-bedrock-api-key-from-env');

        try {
            $client = Client::fromEnvironment(
                region: 'us-east-2',
                requestOptions: ['transporter' => $this->transporter],
            );

            $client->messages->create(
                maxTokens: 1024,
                messages: [['content' => 'Hello', 'role' => 'user']],
                model: 'anthropic.claude-3-5-sonnet-20241022-v2:0',
            );

            $request = $this->getLastRequest();

            $this->assertSame('Bearer test-bedrock-api-key-from-env', $request->getHeaderLine('authorization'));
            $this->assertSame('bedrock-runtime.us-east-2.amazonaws.com', $request->getUri()->getHost());
        } finally {
            if (null !== $originalApiKey) {
                putenv('AWS_BEARER_TOKEN_BEDROCK='.$originalApiKey);
            } else {
                putenv('AWS_BEARER_TOKEN_BEDROCK');
            }
        }
    }

    public function testStreamingWithoutTheAwsSdkNamesThePackageBeforeTheBodyIsRead(): void
    {
        // A process of its own, because an earlier test may have loaded the AWS SDK into this one.
        $child = proc_open([PHP_BINARY, '-r', <<<'PHP'
            (require $argv[1])->setPsr4('Aws\\', []);

            $transporter = new Http\Mock\Client;
            $transporter->setDefaultResponse(
                Http\Discovery\Psr17FactoryDiscovery::findResponseFactory()
                    ->createResponse()
                    ->withHeader('Content-Type', 'application/vnd.amazon.eventstream')
            );
            $client = Anthropic\Bedrock\Client::withApiKey(
                apiKey: 'test-bedrock-api-key',
                region: 'us-east-1',
                requestOptions: ['transporter' => $transporter, 'streamingTransporter' => $transporter],
            );

            try {
                $client->messages->createStream(maxTokens: 1024, messages: [], model: 'anthropic.claude-haiku-4-5-v1:0');
                echo 'createStream returned';
            } catch (Throwable $e) {
                echo $e::class, ': ', $e->getMessage();
            }
            PHP, '--', dirname(__DIR__, 2).'/vendor/autoload.php'], [1 => ['pipe', 'w']], $pipes);
        $this->assertIsResource($child);

        $output = stream_get_contents($pipes[1]);
        proc_close($child);

        $this->assertSame('RuntimeException: The `aws/aws-sdk-php` package is required to decode Bedrock streaming responses.', $output);
    }

    public function testWithCredentialsStillSignsRequests(): void
    {
        $client = Client::withCredentials(
            accessKeyId: 'test-access-key',
            secretAccessKey: 'test-secret-key',
            region: 'us-east-1',
            requestOptions: ['transporter' => $this->transporter],
        );

        $client->messages->create(
            maxTokens: 1024,
            messages: [['content' => 'Hello', 'role' => 'user']],
            model: 'anthropic.claude-3-5-sonnet-20241022-v2:0',
        );

        $request = $this->getLastRequest();

        $this->assertSame('', $request->getHeaderLine('x-api-key'));
        $this->assertStringContainsString('AWS4-HMAC-SHA256', $request->getHeaderLine('authorization'));
        $this->assertNotSame('', $request->getHeaderLine('x-amz-date'));
    }

    public function testErrorHasThePathThatWasSentWithoutTheSignature(): void
    {
        $this->transporter->addResponse(Psr17FactoryDiscovery::findResponseFactory()->createResponse(400));
        $client = Client::withCredentials(
            accessKeyId: 'test-access-key',
            secretAccessKey: 'test-secret-key',
            region: 'us-east-1',
            requestOptions: ['transporter' => $this->transporter],
        );

        try {
            $client->messages->create(maxTokens: 1, messages: [], model: 'm');
            $this->fail('Expected an API status exception');
        } catch (APIStatusException $e) {
            $this->assertSame('/model/m/invoke', $e->request->getUri()->getPath());
            $this->assertFalse($e->request->hasHeader('Authorization'));
        }
    }

    public function testStackTraceOfARequestThatCannotBeBuiltOmitsItsHeaders(): void
    {
        $ignoresArguments = (string) ini_set('zend.exception_ignore_args', '0');

        try {
            Client::withApiKey('test-key', 'us-east-1', requestOptions: ['transporter' => $this->transporter])->request(method: 'get', path: ['v1/thing/%1$s', ''], headers: ['x-key' => 'my-secret']);
            $this->fail('expected the empty path parameter to be refused');
        } catch (\InvalidArgumentException $e) {
            $trace = print_r($e->getTrace(), true);
            $this->assertStringContainsString('v1/thing', $trace);
            $this->assertStringNotContainsString('my-secret', $trace);
        } finally {
            ini_set('zend.exception_ignore_args', $ignoresArguments);
        }
    }

    public function testAnthropicCredentialEnvDoesNotLeak(): void
    {
        $names = ['ANTHROPIC_API_KEY', 'ANTHROPIC_AUTH_TOKEN'];
        $original = array_map(Util::getenv(...), array_combine($names, $names));
        putenv('ANTHROPIC_API_KEY=leaked-key');
        putenv('ANTHROPIC_AUTH_TOKEN=leaked-token');

        try {
            $client = Client::withCredentials(accessKeyId: 'test-access-key', secretAccessKey: 'test-secret-key', region: 'us-east-1');
        } finally {
            foreach ($original as $name => $value) {
                putenv(is_null($value) ? $name : "{$name}={$value}");
            }
        }

        $this->assertSame('', $client->apiKey);
        $this->assertSame('', $client->authToken);
    }

    public function testSigV4CredentialsNotSentOnCrossOriginRedirect(): void
    {
        $client = Client::withCredentials(
            accessKeyId: 'test-access-key',
            secretAccessKey: 'test-secret-key',
            region: 'us-east-1',
            securityToken: 'session-token',
            requestOptions: ['transporter' => $this->transporter],
        );

        $this->transporter->addResponse(
            Psr17FactoryDiscovery::findResponseFactory()
                ->createResponse(307)
                ->withHeader('Location', 'https://elsewhere.example/invoke')
        );

        $client->messages->create(
            maxTokens: 1024,
            messages: [['content' => 'Hello', 'role' => 'user']],
            model: 'anthropic.claude-3-5-sonnet-20241022-v2:0',
        );

        $requests = $this->transporter->getRequests();
        $this->assertCount(2, $requests);
        $this->assertSame('session-token', $requests[0]->getHeaderLine('X-Amz-Security-Token'));
        $this->assertSame('elsewhere.example', $requests[1]->getUri()->getHost());
        $this->assertFalse($requests[1]->hasHeader('Authorization'));
        $this->assertFalse($requests[1]->hasHeader('X-Amz-Security-Token'));
    }

    public function testExtraQueryParamsKeepGeneratedEncoding(): void
    {
        $client = Client::withApiKey(
            apiKey: 'test-bedrock-api-key',
            region: 'us-east-1',
            requestOptions: ['transporter' => $this->transporter],
        );

        $query = ['ids' => ['a', 'b c']];
        $client->messages->create(
            maxTokens: 1024,
            messages: [['content' => 'Hello', 'role' => 'user']],
            model: 'anthropic.claude-3-5-sonnet-20241022-v2:0',
            requestOptions: ['extraQueryParams' => $query],
        );

        $request = $this->getLastRequest();
        $expected = Util::joinUri(Psr17FactoryDiscovery::findUriFactory()->createUri(), path: '', query: $query)->getQuery();

        $this->assertSame('/model/anthropic.claude-3-5-sonnet-20241022-v2:0/invoke', $request->getUri()->getPath());
        $this->assertSame($expected, $request->getUri()->getQuery());
    }

    #[DataProvider('betaResources')]
    public function testBetaHasEveryBedrockResourceThenTheFirstPartyOnes(string $name, string $class): void
    {
        $beta = Client::withApiKey(apiKey: 'test-bedrock-api-key', region: 'us-east-1', requestOptions: ['transporter' => $this->transporter])->beta;

        $this->assertTrue(isset($beta->{$name}));
        $this->assertSame($class, get_debug_type($beta->{$name}));
    }

    /**
     * @return array<string,array{string, string}>
     */
    public static function betaResources(): array
    {
        $resources = [];
        foreach ([BetaService::class, BedrockService::class] as $service) {
            foreach ((new \ReflectionClass($service))->getProperties(\ReflectionProperty::IS_PUBLIC) as $property) {
                $resources[$property->getName()] = [$property->getName(), (string) $property->getType()];
            }
        }

        return $resources;
    }

    public function testBetaResourcesHaveTheTypeOfTheServiceTheyComeFrom(): void
    {
        $beta = Client::withApiKey(apiKey: 'test-bedrock-api-key', region: 'us-east-1', requestOptions: ['transporter' => $this->transporter])->beta;

        // PHPStan checks these arguments too, so lint fails if it stops reading `agents` from the Bedrock service or `files` from the first-party one.
        $classes = self::classes($beta->agents, $beta->files);

        $this->assertSame([BedrockAgentsService::class, FilesService::class], $classes);
    }

    /**
     * @param \Closure(MockClient): Client $client
     * @param non-empty-string $authorization
     */
    #[DataProvider('authModes')]
    public function testBedrockResourceRequestsGoToTheControlPlaneHost(\Closure $client, string $authorization): void
    {
        $client($this->transporter)->beta->agents->retrieve('agent_123');

        $request = $this->getLastRequest();
        $this->assertSame('https://bedrock.us-east-1.amazonaws.com/anthropic/v1/agents/agent_123', (string) $request->getUri());
        $this->assertSame('bedrock.us-east-1.amazonaws.com', $request->getHeaderLine('host'));
        $this->assertMatchesRegularExpression($authorization, $request->getHeaderLine('authorization'));
    }

    /**
     * @return iterable<string,array{\Closure(MockClient): Client, non-empty-string}>
     */
    public static function authModes(): iterable
    {
        yield 'API key' => [
            static fn (MockClient $transporter) => Client::withApiKey(apiKey: 'test-bedrock-api-key', region: 'us-east-1', requestOptions: ['transporter' => $transporter]),
            '~^Bearer test-bedrock-api-key$~',
        ];

        yield 'AWS credentials' => [
            static fn (MockClient $transporter) => Client::withCredentials(accessKeyId: 'test-access-key', secretAccessKey: 'test-secret-key', region: 'us-east-1', requestOptions: ['transporter' => $transporter]),
            '~^AWS4-HMAC-SHA256 Credential=test-access-key/\d{8}/us-east-1/bedrock/aws4_request, SignedHeaders=[^,]*\bhost\b~',
        ];
    }

    public function testARedirectWithinTheControlPlaneKeepsOnePrefix(): void
    {
        $client = Client::withApiKey(apiKey: 'test-bedrock-api-key', region: 'us-east-1', requestOptions: ['transporter' => $this->transporter]);

        $this->transporter->addResponse(
            Psr17FactoryDiscovery::findResponseFactory()
                ->createResponse(307)
                ->withHeader('Location', '/anthropic/v1/agents/agent_456')
        );

        $client->beta->agents->retrieve('agent_123');

        $requests = $this->transporter->getRequests();
        $this->assertCount(2, $requests);
        $this->assertSame('https://bedrock.us-east-1.amazonaws.com/anthropic/v1/agents/agent_123', (string) $requests[0]->getUri());
        $this->assertSame('https://bedrock.us-east-1.amazonaws.com/anthropic/v1/agents/agent_456', (string) $requests[1]->getUri());
    }

    /**
     * @param \Closure(MockClient): Client $client
     * @param non-empty-string $authorization
     */
    #[DataProvider('redirects')]
    public function testARedirectGoesWhereLocationSays(\Closure $client, string $location, string $url, string $authorization): void
    {
        $this->transporter->addResponse(Psr17FactoryDiscovery::findResponseFactory()->createResponse(307)->withHeader('Location', $location));

        $client($this->transporter)->beta->agents->retrieve('agent_123');

        $requests = $this->transporter->getRequests();
        $this->assertCount(2, $requests);
        $this->assertSame($url, (string) $requests[1]->getUri());
        $this->assertMatchesRegularExpression($authorization, $requests[1]->getHeaderLine('authorization'));
    }

    /**
     * @return iterable<string,array{\Closure(MockClient): Client, string, string, non-empty-string}>
     */
    public static function redirects(): iterable
    {
        foreach (self::authModes() as $mode => [$client, $authorization]) {
            yield "{$mode}, a path without the prefix" => [$client, '/v1/agents/agent_456', 'https://bedrock.us-east-1.amazonaws.com/v1/agents/agent_456', $authorization];

            yield "{$mode}, a URL on the same host" => [$client, 'https://bedrock.us-east-1.amazonaws.com/anthropic/v1/agents/agent_456', 'https://bedrock.us-east-1.amazonaws.com/anthropic/v1/agents/agent_456', $authorization];

            yield "{$mode}, a URL on another host" => [$client, 'https://elsewhere.example/v1/agents/agent_456', 'https://elsewhere.example/v1/agents/agent_456', '~^$~'];
        }
    }

    public function testTheNextPageOfABedrockResourceKeepsOnePrefix(): void
    {
        $client = Client::withApiKey(apiKey: 'test-bedrock-api-key', region: 'us-east-1', requestOptions: ['transporter' => $this->transporter]);

        $page = Psr17FactoryDiscovery::findStreamFactory()->createStream('{"data":[],"next_page":"page_2"}');
        $this->transporter->addResponse(Psr17FactoryDiscovery::findResponseFactory()->createResponse()->withHeader('Content-Type', 'application/json')->withBody($page));

        $client->beta->agents->list()->getNextPage();

        $this->assertSame('https://bedrock.us-east-1.amazonaws.com/anthropic/v1/agents?page=page_2', (string) $this->getLastRequest()->getUri());
    }

    public function testBedrockResourceRequestsAreSignedOverThePrefixedPath(): void
    {
        $middleware = new BedrockMiddleware(
            Psr17FactoryDiscovery::findStreamFactory(),
            static fn (RequestInterface $request): RequestInterface => $request->withHeader('x-signed-path', $request->getUri()->getPath()),
        );

        $response = $middleware->handle(
            Psr17FactoryDiscovery::findRequestFactory()->createRequest('GET', 'https://bedrock.us-east-1.amazonaws.com/anthropic/v1/agents/agent_123'),
            static fn (RequestInterface $request): ResponseInterface => Psr17FactoryDiscovery::findResponseFactory()
                ->createResponse()
                ->withHeader('x-signed-path', $request->getHeaderLine('x-signed-path')),
            (new RequestOptions)->withQualifiers(['bedrock' => 'true']),
        );

        $this->assertSame('/anthropic/v1/agents/agent_123', $response->getHeaderLine('x-signed-path'));
    }

    /**
     * @param non-empty-string|null $argument
     */
    #[DataProvider('suppliedBaseUrls')]
    public function testASuppliedBaseUrlTakesBedrockResourceRequests(?string $argument, string $environment, string $url): void
    {
        $original = Util::getenv('ANTHROPIC_BEDROCK_BASE_URL');
        putenv('ANTHROPIC_BEDROCK_BASE_URL='.$environment);

        try {
            $client = Client::withApiKey(apiKey: 'test-bedrock-api-key', region: 'us-east-1', baseUrl: $argument, requestOptions: ['transporter' => $this->transporter]);
        } finally {
            putenv(is_null($original) ? 'ANTHROPIC_BEDROCK_BASE_URL' : 'ANTHROPIC_BEDROCK_BASE_URL='.$original);
        }

        $client->beta->agents->retrieve('agent_123');

        $this->assertSame($url, (string) $this->getLastRequest()->getUri());
    }

    /**
     * @return iterable<string,array{non-empty-string|null, string, string}>
     */
    public static function suppliedBaseUrls(): iterable
    {
        yield 'argument' => ['https://proxy.example.com', '', 'https://proxy.example.com/v1/agents/agent_123'];

        yield 'environment' => [null, 'https://proxy.example.com', 'https://proxy.example.com/v1/agents/agent_123'];

        yield 'the URL the client would derive' => ['https://bedrock-runtime.us-east-1.amazonaws.com', '', 'https://bedrock-runtime.us-east-1.amazonaws.com/v1/agents/agent_123'];

        yield 'a URL that ends in the prefix' => ['https://bedrock.us-east-1.amazonaws.com/anthropic', '', 'https://bedrock.us-east-1.amazonaws.com/anthropic/v1/agents/agent_123'];
    }

    public function testBetaMessagesStayOnTheRuntimeHost(): void
    {
        $client = Client::withApiKey(apiKey: 'test-bedrock-api-key', region: 'us-east-1', requestOptions: ['transporter' => $this->transporter]);

        $client->beta->messages->create(
            maxTokens: 1024,
            messages: [['content' => 'Hello', 'role' => 'user']],
            model: 'anthropic.claude-3-5-sonnet-20241022-v2:0',
        );

        $this->assertSame(
            'https://bedrock-runtime.us-east-1.amazonaws.com/model/anthropic.claude-3-5-sonnet-20241022-v2:0/invoke',
            (string) $this->getLastRequest()->getUri(),
        );
    }

    public function testInferenceProfileArnIsSentAsOnePathSegment(): void
    {
        $client = Client::withApiKey(
            apiKey: 'test-bedrock-api-key',
            region: 'us-east-1',
            requestOptions: ['transporter' => $this->transporter],
        );

        $client->messages->create(
            maxTokens: 1024,
            messages: [['content' => 'Hello', 'role' => 'user']],
            model: 'arn:aws:bedrock:us-east-1:123456789012:inference-profile/us.anthropic.claude-sonnet-4-20250514-v1:0',
        );

        $this->assertSame(
            '/model/arn:aws:bedrock:us-east-1:123456789012:inference-profile%2Fus.anthropic.claude-sonnet-4-20250514-v1:0/invoke',
            $this->getLastRequest()->getUri()->getPath(),
        );
    }

    /**
     * @param \Closure(Client, string): mixed $call
     */
    #[DataProvider('refusedModelCalls')]
    public function testModelThatIsEmptyOrADotSegmentBeforeItsSemicolonThrowsBeforeAnyRequestIsSent(\Closure $call, string $model, string $message): void
    {
        $client = Client::withApiKey(
            apiKey: 'test-bedrock-api-key',
            region: 'us-east-1',
            requestOptions: ['transporter' => $this->transporter],
        );

        try {
            $call($client, $model);
            $this->fail("expected the model \"{$model}\" to be refused");
        } catch (\InvalidArgumentException $e) {
            $this->assertStringContainsString($message, $e->getMessage());
        }

        $this->assertSame([], $this->transporter->getRequests());
    }

    /**
     * @return iterable<string, array{\Closure(Client, string): mixed, string, string}>
     */
    public static function refusedModelCalls(): iterable
    {
        $messages = array_fill_keys(['', ';', ';x', ';a=b', ';..'], 'non-empty string `model`');
        foreach (['.', '..', '.;x', '..;x', '..;', '.;a=b'] as $model) {
            $messages[$model] = "dot segment \"{$model}\"";
        }

        foreach ($messages as $model => $message) {
            yield "create with \"{$model}\"" => [
                static fn (Client $client, string $model) => $client->messages->create(maxTokens: 1024, messages: [], model: $model),
                $model,
                $message,
            ];

            yield "createStream with \"{$model}\"" => [
                static fn (Client $client, string $model) => $client->messages->createStream(maxTokens: 1024, messages: [], model: $model),
                $model,
                $message,
            ];

            yield "countTokens with \"{$model}\"" => [
                static fn (Client $client, string $model) => $client->messages->countTokens(messages: [], model: $model),
                $model,
                $message,
            ];
        }
    }

    #[DataProvider('sentModelsWithSemicolon')]
    public function testAnyOtherModelWithSemicolonIsSentAsOnePathSegment(string $model, string $path): void
    {
        $client = Client::withApiKey(
            apiKey: 'test-bedrock-api-key',
            region: 'us-east-1',
            requestOptions: ['transporter' => $this->transporter],
        );

        $client->messages->create(maxTokens: 1024, messages: [], model: $model);
        $this->assertSame("{$path}/invoke", $this->getLastRequest()->getUri()->getPath());

        $client->messages->countTokens(messages: [], model: $model);
        $this->assertSame("{$path}/count-tokens", $this->getLastRequest()->getUri()->getPath());
    }

    /**
     * @return iterable<string, array{string, string}>
     */
    public static function sentModelsWithSemicolon(): iterable
    {
        yield 'a;b' => ['a;b', '/model/a;b'];

        yield '...;x' => ['...;x', '/model/...;x'];

        yield '..x;y' => ['..x;y', '/model/..x;y'];

        yield 'x;..' => ['x;..', '/model/x;..'];

        yield 'a;b/c' => ['a;b/c', '/model/a;b%2Fc'];
    }

    #[DataProvider('droppedStreams')]
    public function testDroppedStreamRaisesConnectionException(StreamInterface $body): void
    {
        $this->transporter->setDefaultResponse(new Response(200, ['Content-Type' => 'application/vnd.amazon.eventstream'], $body));
        $client = Client::withApiKey(apiKey: 'test-bedrock-api-key', region: 'us-east-1', requestOptions: ['transporter' => $this->transporter]);
        $events = $client->messages->createStream(maxTokens: 1024, messages: [], model: 'm')->getIterator();

        $this->assertSame('message_stop', $events->current()->type);

        try {
            $events->next();
            $this->fail('Expected APIConnectionException');
        } catch (APIConnectionException $e) {
            $this->assertSame('/model/m/invoke-with-response-stream', $e->request->getUri()->getPath());
            $this->assertSame('', $e->request->getHeaderLine('authorization'));
        }
    }

    /** @return iterable<string, array{StreamInterface}> */
    public static function droppedStreams(): iterable
    {
        $chunk = self::eventStreamMessage(
            [':message-type' => 'event', ':event-type' => 'chunk'],
            ['bytes' => base64_encode('{"type":"message_stop"}')],
        );

        $whole = Utils::streamFor($chunk);

        yield 'the read fails' => [FnStream::decorate($whole, [
            'eof' => static fn () => false,
            'read' => static fn (int $length) => $whole->tell() < strlen($chunk) ? $whole->read($length) : throw new \RuntimeException('Unable to read from stream'),
        ])];

        yield 'the body ends inside an event' => [Utils::streamFor($chunk.substr($chunk, 0, -8))];
    }

    public function testErrorSentInTheStreamKeepsItsType(): void
    {
        $body = self::eventStreamMessage([':message-type' => 'exception', ':exception-type' => 'throttlingException'], ['message' => 'Too many requests']);
        $this->transporter->setDefaultResponse(new Response(200, ['Content-Type' => 'application/vnd.amazon.eventstream'], $body));
        $client = Client::withApiKey(apiKey: 'test-bedrock-api-key', region: 'us-east-1', requestOptions: ['transporter' => $this->transporter]);

        try {
            foreach ($client->messages->createStream(maxTokens: 1024, messages: [], model: 'm') as $_);
            $this->fail('Expected APIStatusException');
        } catch (APIStatusException $e) {
            $this->assertSame(['type' => 'error', 'error' => ['type' => 'throttlingException', 'message' => 'Too many requests']], $e->body);
        }
    }

    /**
     * @param array{type: 'enabled', budgetTokens: int}|array{type: 'adaptive'}|null $thinking
     * @param array<string, int|null> $extraBodyParams
     */
    #[DataProvider('countTokensMaxTokens')]
    public function testCountTokensSendsMaxTokens(?array $thinking, array $extraBodyParams, int $expected): void
    {
        $client = Client::withApiKey(apiKey: 'test-bedrock-api-key', region: 'us-east-1', requestOptions: ['transporter' => $this->transporter]);

        $client->messages->countTokens(messages: [], model: 'm', thinking: $thinking, requestOptions: ['extraBodyParams' => $extraBodyParams]);

        /** @var array{input: array{invokeModel: array{body: string}}} $sent */
        $sent = json_decode((string) $this->getLastRequest()->getBody(), associative: true);
        $body = json_decode(base64_decode($sent['input']['invokeModel']['body'], strict: true) ?: '', associative: true);
        $this->assertIsArray($body);
        $this->assertSame($expected, $body['max_tokens'] ?? null);
    }

    /**
     * @return iterable<string, array{array{type: 'enabled', budgetTokens: int}|array{type: 'adaptive'}|null, array<string, int|null>, int}>
     */
    public static function countTokensMaxTokens(): iterable
    {
        yield 'no thinking' => [null, [], 1024];

        yield 'thinking without a budget' => [['type' => 'adaptive'], [], 1024];

        yield 'budget below 1024' => [['type' => 'enabled', 'budgetTokens' => 1023], [], 1024];

        yield 'budget of 1024' => [['type' => 'enabled', 'budgetTokens' => 1024], [], 1025];

        yield 'from the caller' => [['type' => 'enabled', 'budgetTokens' => 2048], ['max_tokens' => 4096], 4096];

        yield 'null from the caller' => [null, ['max_tokens' => null], 1024];
    }

    public function testDroppedCountTokensResponseRaisesConnectionException(): void
    {
        $dropped = new \RuntimeException('Unable to read from stream');
        $body = FnStream::decorate(Utils::streamFor(), ['__toString' => static fn () => throw $dropped]);
        $this->transporter->setDefaultResponse(new Response(200, ['Content-Type' => 'application/json'], $body));
        $client = Client::withApiKey(apiKey: 'test-bedrock-api-key', region: 'us-east-1', requestOptions: ['transporter' => $this->transporter]);

        try {
            $client->messages->countTokens(messages: [], model: 'm');
            $this->fail('Expected APIConnectionException');
        } catch (APIConnectionException $e) {
            $this->assertSame($dropped, $e->getPrevious());
        }
    }

    /**
     * @param array<string,string> $headers
     * @param array<string,string> $payload
     */
    private static function eventStreamMessage(array $headers, array $payload): string
    {
        $encodedHeaders = '';
        foreach ($headers as $name => $value) {
            $encodedHeaders .= pack('C', strlen($name)).$name.pack('Cn', 7, strlen($value)).$value;
        }
        $encodedPayload = json_encode($payload, flags: Util::JSON_ENCODE_FLAGS);
        $prelude = pack('NN', 16 + strlen($encodedHeaders) + strlen($encodedPayload), strlen($encodedHeaders));
        $message = $prelude.pack('N', crc32($prelude)).$encodedHeaders.$encodedPayload;

        return $message.pack('N', crc32($message));
    }

    private function getLastRequest(): RequestInterface
    {
        $request = $this->transporter->getLastRequest();
        assert($request instanceof RequestInterface);

        return $request;
    }

    /**
     * @return list<string>
     */
    private static function classes(BedrockAgentsService $agents, FilesService $files): array
    {
        return [$agents::class, $files::class];
    }
}
