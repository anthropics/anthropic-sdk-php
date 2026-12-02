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

final class RefreshTokenProvider implements AccessTokenProvider, Closeable
{
    private const TOKEN_PATH = '/v1/oauth/token';
    private const BETA_HEADER = 'oauth-2025-04-20';
    private const MAX_ERROR_LENGTH = 256;
    private const OAUTH_ERROR_FIELDS = ['error', 'error_description', 'error_uri'];

    /** Same window in which TokenCache asks for a replacement, so a stored token with less left would come straight back. */
    private const ADVISORY_REFRESH_SECONDS = 120;

    private ClientInterface $httpClient;
    private RequestFactoryInterface $requestFactory;
    private StreamFactoryInterface $streamFactory;

    private ?string $lastIssued = null;

    public function __construct(
        private readonly string $clientId,
        private string $refreshToken,
        private readonly string $credentialsFilePath,
        private readonly string $tokenEndpointBaseUrl = 'https://api.anthropic.com',
        ?ClientInterface $httpClient = null,
        ?RequestFactoryInterface $requestFactory = null,
        ?StreamFactoryInterface $streamFactory = null,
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
        $stored = $this->readCredentialsFile();
        if (is_string($stored['refresh_token'] ?? null) && '' !== $stored['refresh_token']) {
            $this->refreshToken = $stored['refresh_token'];
        }

        // A 401 makes TokenCache call back while the stored token still looks fresh; never re-serve the token that was just rejected.
        $token = self::storedAccessToken($stored);
        if (null === $token || $token->token === $this->lastIssued || $token->isExpired(self::ADVISORY_REFRESH_SECONDS)) {
            $token = $this->refresh($stored);
        }

        $this->lastIssued = $token->token;

        return $token;
    }

    public function close(): void
    {
        // No-op — PSR-18 clients don't have a standard close mechanism.
    }

    /**
     * @param array<string,mixed> $stored
     */
    private function refresh(array $stored): AccessToken
    {
        $body = [
            'grant_type' => 'refresh_token',
            'refresh_token' => $this->refreshToken,
            'client_id' => $this->clientId,
        ];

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

            throw new OAuthException(0, "Refresh token request failed{$reason}", $e);
        }

        $statusCode = $response->getStatusCode();
        $responseBody = (string) $response->getBody();

        if ($statusCode < 200 || $statusCode >= 300) {
            throw new OAuthException($statusCode, self::redactErrorBody($statusCode, $responseBody));
        }

        try {
            /** @var array<string,mixed> $data */
            $data = Util::decodeJson($responseBody);
        } catch (\JsonException $e) {
            throw new OAuthException($statusCode, 'Invalid JSON in refresh token response', $e);
        }

        $accessToken = $data['access_token'] ?? null;
        if (!is_string($accessToken) || '' === $accessToken) {
            throw new OAuthException($statusCode, 'Refresh token response missing access_token');
        }

        $expiresIn = $data['expires_in'] ?? null;
        $expiresAt = is_numeric($expiresIn) && (int) $expiresIn > 0
            ? time() + (int) $expiresIn
            : null;

        // Update the stored refresh token if a new one was provided.
        $newRefreshToken = $data['refresh_token'] ?? null;
        if (is_string($newRefreshToken) && '' !== $newRefreshToken) {
            $this->refreshToken = $newRefreshToken;
        }

        // Write updated tokens back to the credentials file atomically.
        $this->persistCredentials($stored, $accessToken, $expiresAt);

        return new AccessToken($accessToken, $expiresAt);
    }

    /**
     * @return array<string,mixed>
     */
    private function readCredentialsFile(): array
    {
        $content = @file_get_contents($this->credentialsFilePath);
        if (false === $content) {
            return [];
        }

        try {
            /** @var array<string,mixed>|scalar|null $data */
            $data = json_decode($content, associative: true, flags: JSON_THROW_ON_ERROR);
        } catch (\JsonException) {
            return [];
        }

        return is_array($data) ? $data : [];
    }

    /**
     * @param array<string,mixed> $stored
     */
    private static function storedAccessToken(array $stored): ?AccessToken
    {
        $accessToken = $stored['access_token'] ?? null;
        if (!is_string($accessToken) || '' === $accessToken) {
            return null;
        }

        $expiresAt = $stored['expires_at'] ?? null;

        return new AccessToken($accessToken, is_numeric($expiresAt) && (int) $expiresAt > 0 ? (int) $expiresAt : null);
    }

    /**
     * @param array<string,mixed> $stored
     */
    private function persistCredentials(array $stored, string $accessToken, ?int $expiresAt): void
    {
        unset($stored['expires_at']);
        $credentials = [
            ...$stored,
            'version' => '1.0',
            'type' => 'oauth_token',
            'access_token' => $accessToken,
            'refresh_token' => $this->refreshToken,
        ];

        if (!is_null($expiresAt)) {
            $credentials['expires_at'] = $expiresAt;
        }

        $json = json_encode($credentials, flags: JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        // Atomic write: write to temp file then rename.
        $dir = dirname($this->credentialsFilePath);
        $tmpFile = tempnam($dir, '.cred_');
        if (false === $tmpFile) {
            return; // Silently skip persistence if temp file creation fails.
        }

        try {
            file_put_contents($tmpFile, $json);
            chmod($tmpFile, 0600);
            rename($tmpFile, $this->credentialsFilePath);
        } catch (\Throwable) {
            @unlink($tmpFile);
        }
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
        $message = "Refresh token exchange failed with status {$statusCode}";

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
