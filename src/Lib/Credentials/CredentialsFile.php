<?php

declare(strict_types=1);

namespace Anthropic\Lib\Credentials;

use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\SecureFs\SecureFs;
use Anthropic\Core\SecureFs\SecureFsException;
use Anthropic\Core\SecureFs\TrustedPath;
use Anthropic\Core\Util;

final class CredentialsFile
{
    private const ACTIVE_CONFIG_FILE = 'active_config';
    private const DEFAULT_PROFILE = 'default';
    private const CONFIGS_DIR = 'configs';
    private const CREDENTIALS_DIR = 'credentials';

    public function __construct(
        private readonly ?string $configDir = null,
        private readonly ?string $profile = null,
    ) {}

    /**
     * Resolve credentials from the profile-based config/credentials file system.
     *
     * @return CredentialResult|null returns null if no valid profile is found
     *
     * @throws AnthropicException when the owner or permissions of one of the profile's files are unsafe
     */
    public function resolve(): ?CredentialResult
    {
        $configDir = $this->resolveConfigDir();
        $profile = $this->resolveProfile($configDir);

        try {
            $configPath = $configDir->child(self::CONFIGS_DIR)->child("{$profile}.json");
            $credentialsPath = $configDir->child(self::CREDENTIALS_DIR)->child("{$profile}.json");
        } catch (SecureFsException $e) {
            throw new \InvalidArgumentException("Invalid profile name: {$profile}", previous: $e);
        }

        $config = ProfileFile::readJson(SecureFs::readConfigFile(...), $configPath);
        if (null === $config) {
            return null;
        }

        $auth = $config['authentication'] ?? null;
        if (!is_array($auth)) {
            return null;
        }

        /** @var array<string,mixed> $auth */
        $profileBaseUrl = is_string($config['base_url'] ?? null) && '' !== $config['base_url'] ? $config['base_url'] : null;
        $baseUrl = $profileBaseUrl ?? 'https://api.anthropic.com';
        $extraHeaders = [];

        $type = $auth['type'] ?? null;

        $workspaceId = $config['workspace_id'] ?? null;
        // For federation profiles workspace_id is sent in the jwt-bearer exchange body, not as a request header (the minted token is already workspace-scoped, so the header would be ignored).
        if ('oidc_federation' !== $type && is_string($workspaceId) && '' !== $workspaceId) {
            $extraHeaders['anthropic-workspace-id'] = $workspaceId;
        }

        $organizationId = $config['organization_id'] ?? null;

        switch ($type) {
            case 'oidc_federation':
                $provider = $this->buildOidcFederationProvider($auth, $organizationId, $workspaceId, $baseUrl);

                break;

            case 'user_oauth':
                $provider = $this->buildUserOAuthProvider($auth, $credentialsPath, $baseUrl);

                break;

            default:
                return null;
        }

        if (null === $provider) {
            return null;
        }

        return new CredentialResult(
            provider: new TokenCache($provider),
            extraHeaders: $extraHeaders,
            baseUrl: $profileBaseUrl,
        );
    }

    /**
     * @param array<string,mixed> $auth
     */
    private function buildOidcFederationProvider(
        array $auth,
        mixed $organizationId,
        mixed $workspaceId,
        string $baseUrl,
    ): ?AccessTokenProvider {
        $federationRuleId = $auth['federation_rule_id'] ?? null;
        if (!is_string($federationRuleId) || '' === $federationRuleId) {
            return null;
        }

        if (!is_string($organizationId) || '' === $organizationId) {
            return null;
        }

        $serviceAccountId = $auth['service_account_id'] ?? null;
        if (!is_string($serviceAccountId) || '' === $serviceAccountId) {
            $serviceAccountId = null;
        }

        // workspace_id lives at the top-level config (alongside base_url and
        // organization_id), not under the authentication block — it is the same
        // key used for the anthropic-workspace-id header on non-federation
        // profiles. Here it is forwarded into the jwt-bearer exchange body.
        if (!is_string($workspaceId) || '' === $workspaceId) {
            $workspaceId = null;
        }

        $identityProvider = $this->buildIdentityTokenProvider($auth);
        if (null === $identityProvider) {
            return null;
        }

        return new WorkloadIdentityCredentials(
            identityProvider: $identityProvider,
            federationRuleId: $federationRuleId,
            organizationId: $organizationId,
            serviceAccountId: $serviceAccountId,
            workspaceId: $workspaceId,
            tokenEndpointBaseUrl: $baseUrl,
        );
    }

    /**
     * @param array<string,mixed> $auth
     */
    private function buildIdentityTokenProvider(array $auth): ?IdentityTokenProvider
    {
        $identityToken = $auth['identity_token'] ?? null;
        if (!is_array($identityToken)) {
            return null;
        }

        $source = $identityToken['source'] ?? null;

        if ('file' === $source) {
            $path = $identityToken['path'] ?? null;
            if (!is_string($path) || '' === $path) {
                return null;
            }

            return new IdentityTokenFile($path);
        }

        if ('literal' === $source || 'env' === $source) {
            // For literal, the token is inline; for env, read from env var.
            if ('env' === $source) {
                $envVar = $identityToken['env_var'] ?? 'ANTHROPIC_IDENTITY_TOKEN';
                $token = Util::getenv(is_string($envVar) ? $envVar : 'ANTHROPIC_IDENTITY_TOKEN');
            } else {
                $token = $identityToken['token'] ?? null;
            }

            if (!is_string($token) || '' === $token) {
                return null;
            }

            return new IdentityTokenLiteral($token);
        }

        return null;
    }

    /**
     * @param array<string,mixed> $auth
     */
    private function buildUserOAuthProvider(
        array $auth,
        TrustedPath $credentialsPath,
        string $baseUrl,
    ): ?AccessTokenProvider {
        $credentials = ProfileFile::readJson(SecureFs::readSecretFile(...), $credentialsPath);
        if (null === $credentials) {
            return null;
        }

        $clientId = $auth['client_id'] ?? null;

        if (is_string($clientId) && '' !== $clientId) {
            // Refresh-token based OAuth: rotate tokens via the token endpoint.
            $refreshToken = $credentials['refresh_token'] ?? null;
            if (!is_string($refreshToken) || '' === $refreshToken) {
                return null;
            }

            return new RefreshTokenProvider(
                clientId: $clientId,
                refreshToken: $refreshToken,
                credentialsFilePath: $credentialsPath->value(),
                tokenEndpointBaseUrl: $baseUrl,
            );
        }

        // Externally rotated: re-read the credentials file on each call.
        return new ExternallyRotatedToken($credentialsPath->value());
    }

    private function resolveConfigDir(): TrustedPath
    {
        if (null !== $this->configDir) {
            return TrustedPath::trust($this->configDir);
        }

        $appData = '\\' === DIRECTORY_SEPARATOR ? TrustedPath::fromEnv('APPDATA') : null;

        return TrustedPath::fromEnv('ANTHROPIC_CONFIG_DIR')
            ?? $appData?->child('Anthropic')
            ?? TrustedPath::home()->child('.config')->child('anthropic');
    }

    private function resolveProfile(TrustedPath $configDir): string
    {
        if (null !== $this->profile) {
            return $this->profile;
        }

        $envProfile = Util::getenv('ANTHROPIC_PROFILE');
        if (null !== $envProfile && '' !== $envProfile) {
            return $envProfile;
        }

        $profile = trim((string) ProfileFile::read(SecureFs::readConfigFile(...), $configDir->child(self::ACTIVE_CONFIG_FILE)));

        return '' !== $profile ? $profile : self::DEFAULT_PROFILE;
    }
}
