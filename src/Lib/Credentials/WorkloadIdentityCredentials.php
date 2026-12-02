<?php

declare(strict_types=1);

namespace Anthropic\Lib\Credentials;

use Anthropic\Core\Util;
use Anthropic\Lib\Credentials\Contracts\Closeable;
use Http\Discovery\Exception\NotFoundException;
use Http\Discovery\Psr17FactoryDiscovery;
use Http\Discovery\Psr18ClientDiscovery;
use Psr\Http\Client\ClientExceptionInterface;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestFactoryInterface;
use Psr\Http\Message\StreamFactoryInterface;

final class WorkloadIdentityCredentials implements AccessTokenProvider, Closeable
{
    private const TOKEN_PATH = '/v1/oauth/token';
    private const GRANT_TYPE = 'urn:ietf:params:oauth:grant-type:jwt-bearer';
    private const BETA_HEADER = 'oauth-2025-04-20,oidc-federation-2026-04-01';
    private const MAX_ERROR_LENGTH = 256;
    private const OAUTH_ERROR_FIELDS = ['error', 'error_description', 'error_uri'];

    private ClientInterface $httpClient;
    private RequestFactoryInterface $requestFactory;
    private StreamFactoryInterface $streamFactory;

    /**
     * @param string $organizationId the organization's ID
     * @param ?string $workspaceId Optional `wrkspc_*` tagged ID, or the literal
     *                             `"default"` to scope the token to the organization's
     *                             default workspace. When omitted the server picks the
     *                             rule's sole enabled workspace, else the org default
     *                             if the rule covers it. Required when the rule enables
     *                             more than one non-default workspace, or to target a
     *                             specific workspace other than the one the server would
     *                             pick. The minted token is workspace-scoped: per-request
     *                             workspace selection (the `anthropic-workspace-id`
     *                             header) is not supported for federation tokens —
     *                             switching workspaces requires a new token exchange with
     *                             a different `$workspaceId`.
     */
    public function __construct(
        private readonly IdentityTokenProvider $identityProvider,
        private readonly string $federationRuleId,
        private readonly string $organizationId,
        private readonly ?string $serviceAccountId = null,
        private readonly string $tokenEndpointBaseUrl = 'https://api.anthropic.com',
        ?ClientInterface $httpClient = null,
        ?RequestFactoryInterface $requestFactory = null,
        ?StreamFactoryInterface $streamFactory = null,
        // Appended last (rather than alongside other identity inputs) so positional
        // callers from before this parameter was introduced are unaffected.
        private readonly ?string $workspaceId = null,
    ) {
        self::validateEndpointUrl($tokenEndpointBaseUrl);

        try {
            $this->httpClient = $httpClient ?? Psr18ClientDiscovery::find();
            $this->requestFactory = $requestFactory ?? Psr17FactoryDiscovery::findRequestFactory();
            $this->streamFactory = $streamFactory ?? Psr17FactoryDiscovery::findStreamFactory();
        } catch (NotFoundException $e) {
            throw new NotFoundException("No PSR-18 HTTP client or PSR-17 factory found. If you don't have one in your project, run `composer require guzzlehttp/guzzle`.", previous: $e);
        }
    }

    public function fetchToken(): AccessToken
    {
        $assertion = $this->identityProvider->getIdentityToken();

        $body = [
            'grant_type' => self::GRANT_TYPE,
            'assertion' => $assertion,
            'federation_rule_id' => $this->federationRuleId,
            'organization_id' => $this->organizationId,
        ];

        if (!is_null($this->serviceAccountId)) {
            $body['service_account_id'] = $this->serviceAccountId;
        }

        if (!is_null($this->workspaceId)) {
            $body['workspace_id'] = $this->workspaceId;
        }

        $jsonBody = json_encode($body, flags: Util::JSON_ENCODE_FLAGS);
        $url = rtrim($this->tokenEndpointBaseUrl, '/').self::TOKEN_PATH;

        try {
            $request = $this->requestFactory->createRequest('POST', $url);
            $request = $request->withHeader('Content-Type', 'application/json');
            $request = $request->withHeader('anthropic-beta', self::BETA_HEADER);
            $request = $request->withBody($this->streamFactory->createStream($jsonBody));

            $response = $this->httpClient->sendRequest($request);
        } catch (ClientExceptionInterface|\InvalidArgumentException $e) {
            $reason = str_contains($this->tokenEndpointBaseUrl, '@') || str_contains($e->getMessage(), '@')
                ? ' (the reason is left out because the URL may hold a password)'
                : ': '.$e->getMessage();

            throw new OAuthException(0, "Token exchange request failed{$reason}", $e);
        }

        $statusCode = $response->getStatusCode();
        $responseBody = (string) $response->getBody();

        if ($statusCode < 200 || $statusCode >= 300) {
            $message = self::redactErrorBody($statusCode, $responseBody);
            // A 401 from the token exchange usually traces back to a federation
            // rule mismatch. Surface the fix and where to dig further in the
            // error rather than making the user hunt through docs.
            if (401 === $statusCode) {
                $hints = ['Ensure your federation rule matches your identity token'];
                if (is_null($this->workspaceId)) {
                    $hints[] = 'If your federation rule is scoped to multiple workspaces,'
                        ." set the ANTHROPIC_WORKSPACE_ID environment variable, the 'workspace_id'"
                        .' config key, or the workspaceId constructor parameter';
                }
                $hints[] = 'View your authentication events in the Workload identity page'
                    .' of Claude Console for more details';
                $message .= ' '.implode('. ', $hints).'.';
            }

            throw new OAuthException($statusCode, $message);
        }

        try {
            /** @var array<string,mixed> $data */
            $data = Util::decodeJson($responseBody);
        } catch (\JsonException $e) {
            throw new OAuthException($statusCode, 'Invalid JSON in token exchange response', $e);
        }

        $accessToken = $data['access_token'] ?? null;
        if (!is_string($accessToken) || '' === $accessToken) {
            throw new OAuthException($statusCode, 'Token exchange response missing access_token');
        }

        $expiresIn = $data['expires_in'] ?? null;
        $expiresAt = is_numeric($expiresIn) && (int) $expiresIn > 0
            ? time() + (int) $expiresIn
            : null;

        return new AccessToken($accessToken, $expiresAt);
    }

    public function close(): void
    {
        // No-op — PSR-18 clients don't have a standard close mechanism.
    }

    private static function validateEndpointUrl(string $url): void
    {
        $parsed = parse_url($url);
        $scheme = $parsed['scheme'] ?? '';
        $host = $parsed['host'] ?? '';

        if ('https' === $scheme) {
            return;
        }

        if ('http' === $scheme && in_array($host, ['localhost', '127.0.0.1'], true)) {
            return;
        }

        $got = str_contains($url, '@') ? 'the URL is left out because it may hold a password' : "got: {$url}";

        throw new \InvalidArgumentException(
            "Token endpoint URL must use HTTPS ({$got}). HTTP is only allowed for localhost."
        );
    }

    private static function redactErrorBody(int $statusCode, string $responseBody): string
    {
        $message = "Token exchange failed with status {$statusCode}";

        if ('' === $responseBody) {
            return $message;
        }

        try {
            /** @var array<string,mixed> $data */
            $data = json_decode($responseBody, associative: true, flags: JSON_THROW_ON_ERROR);
            $redacted = array_intersect_key($data, array_flip(self::OAUTH_ERROR_FIELDS));

            if ([] !== $redacted) {
                $detail = json_encode($redacted, flags: JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) ?: '';
            } else {
                $detail = mb_substr($responseBody, 0, self::MAX_ERROR_LENGTH);
            }
        } catch (\JsonException) {
            $detail = mb_substr($responseBody, 0, self::MAX_ERROR_LENGTH);
        }

        if (mb_strlen($detail) > self::MAX_ERROR_LENGTH) {
            $detail = mb_substr($detail, 0, self::MAX_ERROR_LENGTH).'...';
        }

        return "{$message}: {$detail}";
    }
}
