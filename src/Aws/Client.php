<?php

declare(strict_types=1);

namespace Anthropic\Aws;

use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Util;
use Anthropic\RequestOptions;
use Psr\Http\Message\RequestInterface;

/**
 * Anthropic AWS gateway client.
 *
 * Connects to the Anthropic AWS gateway at https://aws-external-anthropic.{region}.api.aws
 * with support for API key auth and AWS SigV4 signing.
 *
 * The gateway serves user profiles but not their action URLs, so
 * `$userProfiles->actionURLs` and `$beta->userProfiles->actionURLs` throw an
 * {@see AnthropicException} before any request is sent.
 *
 * Auth is resolved by precedence:
 *  0. $skipAuth (no auth — skips all below)
 *  1. $apiKey arg (Authorization: Bearer header)
 *  2. $awsAccessKey + $awsSecretAccessKey args (SigV4)
 *  3. $awsProfile arg (SigV4 via named profile)
 *  4. ANTHROPIC_AWS_API_KEY env var (Authorization: Bearer header)
 *  5. Default AWS credential chain (SigV4)
 *
 * @phpstan-import-type NormalizedRequest from \Anthropic\Core\BaseClient
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 * @phpstan-import-type OpenTelemetryOptions from \Anthropic\Core\BaseClient
 */
class Client extends \Anthropic\Client
{
    private AwsAuth $auth;

    private ?string $resolvedWorkspaceId;

    /**
     * @param RequestOpts|null $requestOptions
     * @param OpenTelemetryOptions|null $openTelemetry
     */
    public function __construct(
        ?string $apiKey = null,
        ?string $awsAccessKey = null,
        ?string $awsSecretAccessKey = null,
        ?string $awsSessionToken = null,
        ?string $awsProfile = null,
        ?string $awsRegion = null,
        ?string $workspaceId = null,
        ?string $baseUrl = null,
        bool $skipAuth = false,
        RequestOptions|array|null $requestOptions = null,
        array|false|null $openTelemetry = null,
    ) {
        // WorkspaceID: arg > env, required (unless skipAuth)
        $this->resolvedWorkspaceId = $workspaceId ?? Util::getenv('ANTHROPIC_AWS_WORKSPACE_ID');

        if (!$skipAuth && null === $this->resolvedWorkspaceId) {
            throw new \InvalidArgumentException(
                'No workspace ID found; set $workspaceId or ANTHROPIC_AWS_WORKSPACE_ID'
            );
        }

        $this->auth = new AwsAuth(
            serviceName: 'aws-external-anthropic',
            baseUrlPattern: 'https://aws-external-anthropic.{region}.api.aws',
            apiKeyEnvVar: 'ANTHROPIC_AWS_API_KEY',
            baseUrlEnvVar: 'ANTHROPIC_AWS_BASE_URL',
            apiKey: $apiKey,
            awsAccessKey: $awsAccessKey,
            awsSecretAccessKey: $awsSecretAccessKey,
            awsSessionToken: $awsSessionToken,
            awsProfile: $awsProfile,
            awsRegion: $awsRegion,
            baseUrl: $baseUrl,
            skipAuth: $skipAuth,
        );

        // Pass '' for apiKey to suppress ANTHROPIC_API_KEY and
        // ANTHROPIC_AUTH_TOKEN env var lookups. Auth is handled entirely by
        // AwsAuth in this class.
        parent::__construct(
            apiKey: '',
            baseUrl: $this->auth->getBaseUrl(),
            requestOptions: $requestOptions,
            openTelemetry: $openTelemetry,
        );

        // Restore the resolved API key so the public field matches what
        // users passed in, rather than the empty string used above.
        $this->apiKey = $this->auth->getResolvedApiKey() ?? '';
        $this->authToken = '';
    }

    /** @return array<string,string> */
    protected function authHeaders(): array
    {
        return $this->auth->getAuthHeaders();
    }

    /**
     * @internal
     *
     * @param string|list<string> $path
     * @param array<string,mixed> $query
     * @param array<string,string|int|list<string|int>|null> $headers
     * @param RequestOpts|null $opts
     *
     * @return array{NormalizedRequest, RequestOptions, string}
     */
    protected function buildRequest(
        string $method,
        string|array $path,
        #[\SensitiveParameter]
        array $query,
        #[\SensitiveParameter]
        array $headers,
        mixed $body,
        RequestOptions|array|null $opts,
    ): array {
        // Only a request of an SDK method has an API call. Any other is sent whatever its path.
        $route = $opts instanceof RequestOptions ? $opts->apiCall()?->route : null;
        if (null !== $route && 1 === preg_match('~^(?:/v1/organizations/academy/enrollments|/v1/user_profiles/[^/]+/action_urls)$~', $route)) {
            throw new AnthropicException('This endpoint is not available via the AWS gateway — use new Anthropic\Client() for this resource.');
        }

        return parent::buildRequest(
            method: $method,
            path: $path,
            query: $query,
            headers: $headers,
            body: $body,
            opts: $opts,
        );
    }

    /**
     * Applies the client workspace-id header unless the request already carries
     * one (a per-request value wins), then signs the request with SigV4 if configured.
     */
    protected function transformRequest(RequestInterface $request): RequestInterface
    {
        if (null !== $this->resolvedWorkspaceId && !$request->hasHeader('anthropic-workspace-id')) {
            $request = $request->withHeader('anthropic-workspace-id', $this->resolvedWorkspaceId);
        }

        return $this->auth->signRequest($request);
    }
}
