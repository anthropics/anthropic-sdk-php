<?php

declare(strict_types=1);

namespace Tests\Lib\Credentials;

use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\APIConnectionException;
use Anthropic\Lib\Credentials\IdentityTokenLiteral;
use Anthropic\Lib\Credentials\OAuthException;
use Anthropic\Lib\Credentials\WorkloadIdentityCredentials;
use GuzzleHttp\Exception\RequestException;
use GuzzleHttp\Psr7\FnStream;
use GuzzleHttp\Psr7\HttpFactory;
use GuzzleHttp\Psr7\Request;
use GuzzleHttp\Psr7\Response;
use GuzzleHttp\Psr7\Utils;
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
class WorkloadIdentityCredentialsTest extends TestCase
{
    private MockClient $httpClient;

    protected function setUp(): void
    {
        $this->httpClient = new MockClient;
    }

    public function testSuccessfulTokenExchange(): void
    {
        $this->setMockResponse(200, [
            'access_token' => 'sk-ant-oat01-test-token',
            'token_type' => 'Bearer',
            'expires_in' => 600,
        ]);

        $provider = $this->makeProvider();
        $token = $provider->fetchToken();

        $this->assertSame('sk-ant-oat01-test-token', $token->token);
        $this->assertNotNull($token->expiresAt);
        $this->assertGreaterThan(time(), $token->expiresAt);
    }

    public function testTokenExchangeSendsCorrectPayload(): void
    {
        $this->setMockResponse(200, [
            'access_token' => 'tok',
            'token_type' => 'Bearer',
            'expires_in' => 300,
        ]);

        $provider = $this->makeProvider(
            federationRuleId: 'fdrl_01abc',
            organizationId: 'org-uuid-123',
            serviceAccountId: 'svac_01def',
        );
        $provider->fetchToken();

        $request = $this->getLastRequest();

        /** @var array<string,mixed> $body */
        $body = json_decode((string) $request->getBody(), true);

        $this->assertSame('POST', $request->getMethod());
        $this->assertSame('/v1/oauth/token', $request->getUri()->getPath());
        $this->assertSame('application/json', $request->getHeaderLine('Content-Type'));
        $this->assertSame('urn:ietf:params:oauth:grant-type:jwt-bearer', $body['grant_type']);
        $this->assertSame('test-jwt-assertion', $body['assertion']);
        $this->assertSame('fdrl_01abc', $body['federation_rule_id']);
        $this->assertSame('org-uuid-123', $body['organization_id']);
        $this->assertSame('svac_01def', $body['service_account_id']);
        $this->assertArrayNotHasKey('workspace_id', $body);
    }

    public function testTokenExchangeBetaHeaders(): void
    {
        $this->setMockResponse(200, [
            'access_token' => 'tok',
            'token_type' => 'Bearer',
            'expires_in' => 300,
        ]);

        $this->makeProvider()->fetchToken();
        $request = $this->getLastRequest();

        $betaHeader = $request->getHeaderLine('anthropic-beta');
        $this->assertStringContainsString('oauth-2025-04-20', $betaHeader);
        $this->assertStringContainsString('oidc-federation-2026-04-01', $betaHeader);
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
        $leftOut = 'Token exchange request failed (the reason is left out because the URL may hold a password)';

        yield 'password' => ['https://user:pw-dummy@gw.invalid', $leftOut];

        yield 'password with @ and /' => ['https://user:a@b/dummy@gw.invalid', $leftOut];

        yield 'password with ?' => ['https://user:12?dummy@gw.invalid', $leftOut];

        yield 'password with #' => ['https://user:12#dummy@gw.invalid', $leftOut];

        yield 'no @' => ['https://gw.invalid', 'Token exchange request failed: Could not resolve host for "https://gw.invalid/v1/oauth/token".'];
    }

    /** @param class-string<AnthropicException> $expected */
    #[DataProvider('clientReasonProvider')]
    public function testTransportFailureReason(\Exception $clientException, string $expected, string $message): void
    {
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
        $leftOut = 'Token exchange request failed (the reason is left out because the URL may hold a password)';

        yield 'proxy password' => [
            new NetworkException('Failed to connect to http://user:pw-dummy@proxy.invalid:8080', $request),
            APIConnectionException::class,
            $leftOut,
        ];

        yield 'no @' => [
            new NetworkException('Failed to connect to http://proxy.invalid:8080', $request),
            APIConnectionException::class,
            'Token exchange request failed: Failed to connect to http://proxy.invalid:8080',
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
            'Token exchange request failed (the reason is left out because the URL may hold a password)',
        ];

        yield 'no @' => ['https://[gw.invalid', 'Token exchange request failed: Invalid host: "[gw.invalid"'];
    }

    public function testLocalhostAllowedWithHttp(): void
    {
        $this->setMockResponse(200, [
            'access_token' => 'tok',
            'token_type' => 'Bearer',
            'expires_in' => 300,
        ]);

        $provider = new WorkloadIdentityCredentials(
            identityProvider: new IdentityTokenLiteral('jwt'),
            federationRuleId: 'fdrl_01x',
            organizationId: 'org-1',
            tokenEndpointBaseUrl: 'http://localhost:8080',
            httpClient: $this->httpClient,
            requestFactory: Psr17FactoryDiscovery::findRequestFactory(),
            streamFactory: Psr17FactoryDiscovery::findStreamFactory(),
        );

        $token = $provider->fetchToken();
        $this->assertSame('tok', $token->token);
    }

    public function testErrorResponseThrowsOAuthException(): void
    {
        $this->setMockResponse(401, [
            'error' => 'invalid_grant',
            'error_description' => 'The assertion is expired',
        ]);

        $provider = $this->makeProvider();

        $this->expectException(OAuthException::class);

        $provider->fetchToken();
    }

    #[DataProvider('cutOffErrorResponses')]
    public function testErrorResponseWithACutOffBodyThrowsOAuthException(\Exception|ResponseInterface $result): void
    {
        if ($result instanceof ResponseInterface) {
            $this->httpClient->setDefaultResponse($result);
        } else {
            $this->httpClient->setDefaultException($result);
        }

        try {
            $this->makeProvider()->fetchToken();
            $this->fail('Expected OAuthException');
        } catch (OAuthException $e) {
            $this->assertSame(401, $e->statusCode);
            $this->assertStringNotContainsString('this-should-not-appear', $e->getMessage());
        }
    }

    /** @return iterable<string, array{\Exception|ResponseInterface}> */
    public static function cutOffErrorResponses(): iterable
    {
        yield 'the client reads the body' => [new RequestException(
            'Transfer closed',
            new Request('POST', '/'),
            new Response(401, body: '{"error":"invalid_client","secret_field":"this-should-not-appear'),
        )];

        yield 'the client leaves the body unread' => [new Response(401, body: FnStream::decorate(Utils::streamFor(), [
            '__toString' => static fn () => throw new \RuntimeException('Unable to read from stream'),
        ]))];
    }

    public function testErrorBodyIsRedacted(): void
    {
        $this->setMockResponse(400, [
            'error' => 'invalid_request',
            'error_description' => 'Bad assertion',
            'secret_field' => 'this-should-not-appear',
        ]);

        $provider = $this->makeProvider();

        try {
            $provider->fetchToken();
            $this->fail('Expected OAuthException');
        } catch (OAuthException $e) {
            $this->assertStringContainsString('invalid_request', $e->getMessage());
            $this->assertStringContainsString('Bad assertion', $e->getMessage());
            $this->assertStringNotContainsString('this-should-not-appear', $e->getMessage());
        }
    }

    public function test401WithoutWorkspaceIdIncludesHint(): void
    {
        // No workspaceId — the hint should include the federation-rule guidance,
        // the workspace-id remedy, and the auth-events pointer.
        $this->setMockResponse(401, ['error' => 'unauthorized']);

        $provider = $this->makeProvider(workspaceId: null);

        try {
            $provider->fetchToken();
            $this->fail('Expected OAuthException');
        } catch (OAuthException $e) {
            $this->assertStringContainsString('Ensure your federation rule matches your identity token', $e->getMessage());
            $this->assertStringContainsString('ANTHROPIC_WORKSPACE_ID', $e->getMessage());
            $this->assertStringContainsString('View your authentication events', $e->getMessage());
        }
    }

    public function test401WithWorkspaceIdSetOmitsWorkspaceHint(): void
    {
        // workspaceId already set — the workspace-id remedy is noise, but the
        // federation-rule and auth-events guidance still applies.
        $this->setMockResponse(401, ['error' => 'unauthorized']);

        $provider = $this->makeProvider(workspaceId: 'wrkspc_x');

        try {
            $provider->fetchToken();
            $this->fail('Expected OAuthException');
        } catch (OAuthException $e) {
            $this->assertStringContainsString('Ensure your federation rule', $e->getMessage());
            $this->assertStringContainsString('View your authentication events', $e->getMessage());
            $this->assertStringNotContainsString('ANTHROPIC_WORKSPACE_ID', $e->getMessage());
        }
    }

    public function testNon401WithoutWorkspaceIdOmitsHint(): void
    {
        // The hint is 401-specific; a 5xx or 400 shouldn't suggest a config change.
        $this->setMockResponse(500, ['error' => 'server_error']);

        $provider = $this->makeProvider(workspaceId: null);

        try {
            $provider->fetchToken();
            $this->fail('Expected OAuthException');
        } catch (OAuthException $e) {
            $this->assertStringNotContainsString('Ensure your federation rule', $e->getMessage());
            $this->assertStringNotContainsString('ANTHROPIC_WORKSPACE_ID', $e->getMessage());
            $this->assertStringNotContainsString('View your authentication events', $e->getMessage());
        }
    }

    public function testMissingAccessTokenThrows(): void
    {
        $this->setMockResponse(200, ['token_type' => 'Bearer', 'expires_in' => 300]);

        $provider = $this->makeProvider();

        $this->expectException(OAuthException::class);
        $this->expectExceptionMessage('missing access_token');

        $provider->fetchToken();
    }

    public function testTokenWithoutExpiresIn(): void
    {
        $this->setMockResponse(200, [
            'access_token' => 'tok_no_expiry',
            'token_type' => 'Bearer',
        ]);

        $provider = $this->makeProvider();
        $token = $provider->fetchToken();

        $this->assertSame('tok_no_expiry', $token->token);
        $this->assertNull($token->expiresAt);
    }

    public function testExpiresInAsStringIsParsed(): void
    {
        $this->setMockResponse(200, [
            'access_token' => 'tok',
            'token_type' => 'Bearer',
            'expires_in' => '3600',
        ]);

        $provider = $this->makeProvider();
        $token = $provider->fetchToken();

        $this->assertSame('tok', $token->token);
        $this->assertNotNull($token->expiresAt);
        $this->assertGreaterThan(time(), $token->expiresAt);
    }

    public function testExpiresInAsZeroStringGivesNullExpiry(): void
    {
        $this->setMockResponse(200, [
            'access_token' => 'tok',
            'token_type' => 'Bearer',
            'expires_in' => '0',
        ]);

        $provider = $this->makeProvider();
        $token = $provider->fetchToken();

        $this->assertNull($token->expiresAt);
    }

    public function testExpiresInAsNonNumericStringGivesNullExpiry(): void
    {
        $this->setMockResponse(200, [
            'access_token' => 'tok',
            'token_type' => 'Bearer',
            'expires_in' => 'never',
        ]);

        $provider = $this->makeProvider();
        $token = $provider->fetchToken();

        $this->assertNull($token->expiresAt);
    }

    public function testServiceAccountIdOmittedWhenNull(): void
    {
        $this->setMockResponse(200, [
            'access_token' => 'tok',
            'token_type' => 'Bearer',
            'expires_in' => 300,
        ]);

        $this->makeProvider(serviceAccountId: null)->fetchToken();
        $request = $this->getLastRequest();

        /** @var array<string,mixed> $body */
        $body = json_decode((string) $request->getBody(), true);

        $this->assertArrayNotHasKey('service_account_id', $body);
        $this->assertArrayNotHasKey('workspace_id', $body);
    }

    public function testWorkspaceIdIncluded(): void
    {
        $this->setMockResponse(200, [
            'access_token' => 'tok',
            'token_type' => 'Bearer',
            'expires_in' => 300,
        ]);

        $this->makeProvider(workspaceId: 'wrkspc_01abc')->fetchToken();
        $request = $this->getLastRequest();

        /** @var array<string,mixed> $body */
        $body = json_decode((string) $request->getBody(), true);

        $this->assertSame('wrkspc_01abc', $body['workspace_id']);
    }

    public function testWorkspaceIdDefaultSentinel(): void
    {
        $this->setMockResponse(200, [
            'access_token' => 'tok',
            'token_type' => 'Bearer',
            'expires_in' => 300,
        ]);

        $this->makeProvider(workspaceId: 'default')->fetchToken();
        $request = $this->getLastRequest();

        /** @var array<string,mixed> $body */
        $body = json_decode((string) $request->getBody(), true);

        $this->assertSame('default', $body['workspace_id']);
    }

    private function makeProvider(
        string $federationRuleId = 'fdrl_01test',
        string $organizationId = 'org-test-uuid',
        ?string $serviceAccountId = null,
        ?string $workspaceId = null,
        string $tokenEndpointBaseUrl = 'https://api.anthropic.com',
        ?RequestFactoryInterface $requestFactory = null,
        ?ClientInterface $httpClient = null,
    ): WorkloadIdentityCredentials {
        return new WorkloadIdentityCredentials(
            identityProvider: new IdentityTokenLiteral('test-jwt-assertion'),
            federationRuleId: $federationRuleId,
            organizationId: $organizationId,
            serviceAccountId: $serviceAccountId,
            workspaceId: $workspaceId,
            tokenEndpointBaseUrl: $tokenEndpointBaseUrl,
            httpClient: $httpClient ?? $this->httpClient,
            requestFactory: $requestFactory ?? Psr17FactoryDiscovery::findRequestFactory(),
            streamFactory: Psr17FactoryDiscovery::findStreamFactory(),
        );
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
