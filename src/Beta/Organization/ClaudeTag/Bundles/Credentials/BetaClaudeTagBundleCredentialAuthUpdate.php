<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials;

use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialAuthUpdate\Type;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * How the credential authenticates.
 *
 * @phpstan-import-type BetaClaudeTagBundleCredentialBearerAuthParamShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialBearerAuthParam
 * @phpstan-import-type BetaClaudeTagBundleCredentialBasicAuthParamShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialBasicAuthParam
 * @phpstan-import-type BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthUpdateShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthUpdate
 * @phpstan-import-type BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthUpdateShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthUpdate
 * @phpstan-import-type BetaClaudeTagBundleCredentialHeaderParamShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialHeaderParam
 *
 * @phpstan-type BetaClaudeTagBundleCredentialAuthUpdateVariants = BetaClaudeTagBundleCredentialBearerAuthParam|BetaClaudeTagBundleCredentialBasicAuthParam|BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthUpdate|BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthUpdate
 * @phpstan-type BetaClaudeTagBundleCredentialAuthUpdateShape = BetaClaudeTagBundleCredentialAuthUpdateVariants|BetaClaudeTagBundleCredentialBearerAuthParamShape|BetaClaudeTagBundleCredentialBasicAuthParamShape|BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthUpdateShape|BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthUpdateShape
 */
final class BetaClaudeTagBundleCredentialAuthUpdate implements ConverterSource
{
    use SdkUnion;

    public static function discriminator(): string
    {
        return 'type';
    }

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [
            'bearer' => BetaClaudeTagBundleCredentialBearerAuthParam::class,
            'basic' => BetaClaudeTagBundleCredentialBasicAuthParam::class,
            'gcp_service_account_key' => BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthUpdate::class,
            'oauth2_jwt_bearer' => BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthUpdate::class,
        ];
    }

    /**
     * Constructs the variant whose `type` matches the given value, forwarding the remaining arguments to its own `with()`.
     *
     * @param list<BetaClaudeTagBundleCredentialHeaderParam|BetaClaudeTagBundleCredentialHeaderParamShape>|null $headers
     *
     * @return ($type is Type::BEARER|'bearer' ? BetaClaudeTagBundleCredentialBearerAuthParam : ($type is Type::BASIC|'basic' ? BetaClaudeTagBundleCredentialBasicAuthParam : ($type is Type::GCP_SERVICE_ACCOUNT_KEY|'gcp_service_account_key' ? BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthUpdate : ($type is Type::OAUTH2_JWT_BEARER|'oauth2_jwt_bearer' ? BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthUpdate : BetaClaudeTagBundleCredentialBearerAuthParam|BetaClaudeTagBundleCredentialBasicAuthParam|BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthUpdate|BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthUpdate))))
     *
     * @throws \UnhandledMatchError
     */
    public static function with(
        Type|string $type,
        ?array $headers = null,
        ?string $password = null,
        ?string $username = null,
        ?string $key = null,
        ?string $scope = null,
        ?string $subject = null,
        ?string $audience = null,
        ?string $issuer = null,
        ?int $jwtLifetimeSeconds = null,
        ?string $privateKey = null,
        ?string $tokenEndpoint = null,
    ): BetaClaudeTagBundleCredentialBearerAuthParam|BetaClaudeTagBundleCredentialBasicAuthParam|BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthUpdate|BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthUpdate {
        return match ($type) {
            Type::BEARER, 'bearer' => BetaClaudeTagBundleCredentialBearerAuthParam::with(
                headers: $headers ?? throw new \ArgumentCountError(
                    '$headers is required'
                ),
            ),
            Type::BASIC, 'basic' => BetaClaudeTagBundleCredentialBasicAuthParam::with(
                password: $password ?? throw new \ArgumentCountError(
                    '$password is required'
                ),
                username: $username ?? throw new \ArgumentCountError(
                    '$username is required'
                ),
            ),
            Type::GCP_SERVICE_ACCOUNT_KEY, 'gcp_service_account_key' => BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthUpdate::with(
                key: $key,
                scope: $scope,
                subject: $subject,
            ),
            Type::OAUTH2_JWT_BEARER, 'oauth2_jwt_bearer' => BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthUpdate::with(
                audience: $audience,
                issuer: $issuer,
                jwtLifetimeSeconds: $jwtLifetimeSeconds,
                privateKey: $privateKey,
                scope: $scope,
                subject: $subject,
                tokenEndpoint: $tokenEndpoint,
            ),
            default => throw new \UnhandledMatchError(
                sprintf('Unhandled match case %s', var_export($type, true))
            ),
        };
    }
}
