<?php

declare(strict_types=1);

namespace Tests\Lib\Credentials;

use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\APIConnectionException;
use Anthropic\Lib\Credentials\OAuthException;
use Anthropic\Lib\Credentials\RefreshTokenProvider;
use GuzzleHttp\Psr7\HttpFactory;
use Http\Client\Exception\NetworkException;
use Http\Discovery\Psr17FactoryDiscovery;
use Http\Mock\Client as MockClient;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

/**
 * @internal
 *
 * @coversNothing
 */
class RefreshTokenProviderTest extends TestCase
{
    private MockClient $httpClient;

    private string $credentialsPath;

    protected function setUp(): void
    {
        $this->httpClient = new MockClient;
        $this->credentialsPath = sys_get_temp_dir().DIRECTORY_SEPARATOR.'anthropic_rt_test_'.uniqid().'.json';
    }

    protected function tearDown(): void
    {
        if (is_file($this->credentialsPath)) {
            unlink($this->credentialsPath);
        }
    }

    public function testFreshStoredAccessTokenReturnedWithoutRefresh(): void
    {
        $this->writeCredentials(['access_token' => 'tok_disk', 'expires_at' => time() + 3600, 'refresh_token' => 'rt_disk']);

        $token = $this->makeProvider()->fetchToken();

        $this->assertSame('tok_disk', $token->token);
        $this->assertCount(0, $this->httpClient->getRequests());
    }

    public function testExpiredStoredTokenRefreshedWithDiskRefreshTokenAndPersisted(): void
    {
        $this->writeCredentials([
            'version' => '1.0',
            'scope' => 'user:inference',
            'access_token' => 'tok_old',
            'expires_at' => time() - 60,
            'refresh_token' => 'rt_disk',
        ]);
        $this->setMockResponse(200, ['access_token' => 'tok_new', 'expires_in' => 3600, 'refresh_token' => 'rt_rotated']);

        $token = $this->makeProvider(refreshToken: 'rt_stale')->fetchToken();

        $this->assertSame('tok_new', $token->token);
        $this->assertCount(1, $this->httpClient->getRequests());

        $request = $this->getLastRequest();
        $this->assertSame('/v1/oauth/token', $request->getUri()->getPath());
        $this->assertSame('oauth-2025-04-20', $request->getHeaderLine('anthropic-beta'));

        /** @var array<string,mixed> $body */
        $body = json_decode((string) $request->getBody(), true);
        $this->assertSame(['grant_type' => 'refresh_token', 'refresh_token' => 'rt_disk', 'client_id' => 'client_test'], $body);

        $stored = $this->readCredentials();
        $this->assertSame('1.0', $stored['version']);
        $this->assertSame('user:inference', $stored['scope']);
        $this->assertSame('oauth_token', $stored['type']);
        $this->assertSame('tok_new', $stored['access_token']);
        $this->assertSame('rt_rotated', $stored['refresh_token']);
        $this->assertEqualsWithDelta(time() + 3600, $stored['expires_at'], 5);
        $this->assertSame(0600, fileperms($this->credentialsPath) & 0777);
    }

    public function testPicksUpAccessTokenRefreshedByAnotherProcess(): void
    {
        $this->writeCredentials(['access_token' => 'tok_a', 'expires_at' => time() + 3600, 'refresh_token' => 'rt_a']);
        $provider = $this->makeProvider();

        $this->assertSame('tok_a', $provider->fetchToken()->token);

        $this->writeCredentials(['access_token' => 'tok_b', 'expires_at' => time() + 3600, 'refresh_token' => 'rt_b']);

        $this->assertSame('tok_b', $provider->fetchToken()->token);
        $this->assertCount(0, $this->httpClient->getRequests());
    }

    public function testRefreshesWhenAskedAgainForTheTokenItLastIssued(): void
    {
        $this->writeCredentials(['access_token' => 'tok_a', 'expires_at' => time() + 3600, 'refresh_token' => 'rt_a']);
        $this->setMockResponse(200, ['access_token' => 'tok_new', 'expires_in' => 3600]);
        $provider = $this->makeProvider();

        $this->assertSame('tok_a', $provider->fetchToken()->token);
        $this->assertCount(0, $this->httpClient->getRequests());

        $this->assertSame('tok_new', $provider->fetchToken()->token);
        $this->assertCount(1, $this->httpClient->getRequests());
        $this->assertSame('rt_a', $this->readCredentials()['refresh_token']);
    }

    public function testFallsBackToConstructorRefreshTokenWhenFileIsMissing(): void
    {
        $this->setMockResponse(200, ['access_token' => 'tok_new', 'expires_in' => 3600]);

        $token = $this->makeProvider(refreshToken: 'rt_ctor')->fetchToken();

        $this->assertSame('tok_new', $token->token);

        /** @var array<string,mixed> $body */
        $body = json_decode((string) $this->getLastRequest()->getBody(), true);
        $this->assertSame('rt_ctor', $body['refresh_token']);
    }

    public function testFileThatOthersCanReadIsRefused(): void
    {
        $this->writeCredentials(['access_token' => 'tok_disk', 'expires_at' => time() + 3600, 'refresh_token' => 'rt_disk']);
        chmod($this->credentialsPath, 0640);

        try {
            $this->makeProvider()->fetchToken();
            $this->fail('Expected AnthropicException');
        } catch (AnthropicException $e) {
            $this->assertStringContainsString('chmod 600', $e->getMessage());
            $this->assertCount(0, $this->httpClient->getRequests());
        }
    }

    public function testFileThatCannotBeReadOrWrittenIsPassedOver(): void
    {
        mkdir($this->credentialsPath);
        $this->setMockResponse(200, ['access_token' => 'tok_new', 'expires_in' => 3600]);

        try {
            $this->assertSame('tok_new', $this->makeProvider()->fetchToken()->token);
        } finally {
            rmdir($this->credentialsPath);
        }
    }

    #[DataProvider('insecureEndpointProvider')]
    public function testHttpsEnforced(string $url, string $message): void
    {
        try {
            $this->makeProvider(tokenEndpointBaseUrl: $url);
            $this->fail('Expected InvalidArgumentException');
        } catch (\InvalidArgumentException $e) {
            $this->assertSame($message, $e->getMessage());
        }
    }

    /** @return iterable<string, array{string, string}> */
    public static function insecureEndpointProvider(): iterable
    {
        $leftOut = 'Token endpoint URL must use HTTPS (the URL is left out because it may hold a password). HTTP is only allowed for localhost.';

        yield 'password' => ['http://user:pw-dummy@gw.invalid', $leftOut];

        yield 'password with @ and /' => ['http://user:a@b/dummy@gw.invalid', $leftOut];

        yield 'password with ?' => ['http://user:pw?dummy@gw.invalid', $leftOut];

        yield 'password with #' => ['http://user:pw#dummy@gw.invalid', $leftOut];

        yield 'https URL that does not parse' => ['https://user:pw#dummy@gw.invalid:notaport', $leftOut];

        yield 'no @' => ['http://gw.invalid', 'Token endpoint URL must use HTTPS (got: http://gw.invalid). HTTP is only allowed for localhost.'];

        yield 'no @ and no scheme' => ['gw.invalid:8080/x', 'Token endpoint URL must use HTTPS (got: gw.invalid:8080/x). HTTP is only allowed for localhost.'];
    }

    #[DataProvider('unreachableEndpointProvider')]
    public function testTransportFailure(string $url, string $message): void
    {
        $this->writeCredentials(['refresh_token' => 'rt_disk']);
        $quotesUrl = new NetworkException(
            "Could not resolve host for \"{$url}/v1/oauth/token\".",
            Psr17FactoryDiscovery::findRequestFactory()->createRequest('POST', '/'),
        );
        $this->httpClient->setDefaultException($quotesUrl);

        try {
            $this->makeProvider(tokenEndpointBaseUrl: $url)->fetchToken();
            $this->fail('Expected APIConnectionException');
        } catch (APIConnectionException $e) {
            $this->assertSame('Anthropic API Connection Error'.PHP_EOL.$message, $e->getMessage());
            $this->assertSame($quotesUrl, $e->getPrevious());
        }
    }

    /** @return iterable<string, array{string, string}> */
    public static function unreachableEndpointProvider(): iterable
    {
        $leftOut = 'Refresh token request failed (the reason is left out because the URL may hold a password)';

        yield 'password' => ['https://user:pw-dummy@gw.invalid', $leftOut];

        yield 'password with @ and /' => ['https://user:a@b/dummy@gw.invalid', $leftOut];

        yield 'password with ?' => ['https://user:12?dummy@gw.invalid', $leftOut];

        yield 'password with #' => ['https://user:12#dummy@gw.invalid', $leftOut];

        yield 'no @' => ['https://gw.invalid', 'Refresh token request failed: Could not resolve host for "https://gw.invalid/v1/oauth/token".'];
    }

    /** @param class-string<AnthropicException> $expected */
    #[DataProvider('clientReasonProvider')]
    public function testTransportFailureReason(\Exception $clientException, string $expected, string $message): void
    {
        $this->writeCredentials(['refresh_token' => 'rt_disk']);
        $httpClient = new class($clientException) implements ClientInterface {
            public function __construct(private \Exception $exception) {}

            public function sendRequest(RequestInterface $request): ResponseInterface
            {
                throw $this->exception;
            }
        };

        try {
            $this->makeProvider(tokenEndpointBaseUrl: 'https://gw.invalid', httpClient: $httpClient)->fetchToken();
            $this->fail('Expected an exception');
        } catch (AnthropicException $e) {
            $this->assertInstanceOf($expected, $e);
            $this->assertStringEndsWith(PHP_EOL.$message, $e->getMessage());
            $this->assertStringNotContainsString('pw-dummy', $e->getMessage());
            $this->assertSame($clientException, $e->getPrevious());
        }
    }

    /** @return iterable<string, array{\Exception, class-string<AnthropicException>, string}> */
    public static function clientReasonProvider(): iterable
    {
        $request = Psr17FactoryDiscovery::findRequestFactory()->createRequest('POST', '/');
        $leftOut = 'Refresh token request failed (the reason is left out because the URL may hold a password)';

        yield 'proxy password' => [
            new NetworkException('Failed to connect to http://user:pw-dummy@proxy.invalid:8080', $request),
            APIConnectionException::class,
            $leftOut,
        ];

        yield 'no @' => [
            new NetworkException('Failed to connect to http://proxy.invalid:8080', $request),
            APIConnectionException::class,
            'Refresh token request failed: Failed to connect to http://proxy.invalid:8080',
        ];

        yield 'not a PSR-18 exception' => [
            new \InvalidArgumentException('Invalid URL: https://user:pw-dummy@gw.invalid/v1/oauth/token'),
            OAuthException::class,
            $leftOut,
        ];
    }

    #[DataProvider('unparsableEndpointProvider')]
    public function testRequestFactoryFailure(string $url, string $message): void
    {
        $this->writeCredentials(['refresh_token' => 'rt_disk']);

        try {
            $this->makeProvider(tokenEndpointBaseUrl: $url, requestFactory: new HttpFactory)->fetchToken();
            $this->fail('Expected OAuthException');
        } catch (OAuthException $e) {
            $this->assertSame('Anthropic OAuth Error'.PHP_EOL.$message, $e->getMessage());
            $this->assertStringNotContainsString('pw-dummy', $e->getMessage());
            $this->assertInstanceOf(\InvalidArgumentException::class, $e->getPrevious());
        }
    }

    /** @return iterable<string, array{string, string}> */
    public static function unparsableEndpointProvider(): iterable
    {
        yield 'password' => [
            'https://user:pw-dummy@2001:db8::100]',
            'Refresh token request failed (the reason is left out because the URL may hold a password)',
        ];

        yield 'no @' => ['https://[gw.invalid', 'Refresh token request failed: Invalid host: "[gw.invalid"'];
    }

    private function makeProvider(
        string $refreshToken = 'rt_ctor',
        string $tokenEndpointBaseUrl = 'https://api.anthropic.com',
        ?RequestFactoryInterface $requestFactory = null,
        ?ClientInterface $httpClient = null,
    ): RefreshTokenProvider {
        return new RefreshTokenProvider(
            clientId: 'client_test',
            refreshToken: $refreshToken,
            credentialsFilePath: $this->credentialsPath,
            tokenEndpointBaseUrl: $tokenEndpointBaseUrl,
            httpClient: $httpClient ?? $this->httpClient,
            requestFactory: $requestFactory ?? Psr17FactoryDiscovery::findRequestFactory(),
            streamFactory: Psr17FactoryDiscovery::findStreamFactory(),
        );
    }

    /**
     * @param array<string,mixed> $credentials
     */
    private function writeCredentials(array $credentials): void
    {
        file_put_contents($this->credentialsPath, json_encode($credentials, JSON_THROW_ON_ERROR));
        chmod($this->credentialsPath, 0600);
    }

    /**
     * @return array<mixed>
     */
    private function readCredentials(): array
    {
        $data = json_decode((string) file_get_contents($this->credentialsPath), true, flags: JSON_THROW_ON_ERROR);
        self::assertIsArray($data);

        return $data;
    }

    /**
     * @param array<string,mixed> $body
     */
    private function setMockResponse(int $status, array $body): void
    {
        $response = Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse($status)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream(json_encode($body) ?: '{}'))
        ;

        $this->httpClient->setDefaultResponse($response);
    }

    private function getLastRequest(): RequestInterface
    {
        $request = $this->httpClient->getLastRequest();
        assert($request instanceof RequestInterface);

        return $request;
    }
}
