<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials;

use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialAuthParam\Type;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * How the credential authenticates, with its secret.
 *
 * @phpstan-import-type BetaClaudeTagBundleCredentialBearerAuthParamShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialBearerAuthParam
 * @phpstan-import-type BetaClaudeTagBundleCredentialBasicAuthParamShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialBasicAuthParam
 * @phpstan-import-type BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthParamShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthParam
 * @phpstan-import-type BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthParamShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthParam
 * @phpstan-import-type BetaClaudeTagBundleCredentialHeaderParamShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialHeaderParam
 *
 * @phpstan-type BetaClaudeTagBundleCredentialAuthParamVariants = BetaClaudeTagBundleCredentialBearerAuthParam|BetaClaudeTagBundleCredentialBasicAuthParam|BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthParam|BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthParam
 * @phpstan-type BetaClaudeTagBundleCredentialAuthParamShape = BetaClaudeTagBundleCredentialAuthParamVariants|BetaClaudeTagBundleCredentialBearerAuthParamShape|BetaClaudeTagBundleCredentialBasicAuthParamShape|BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthParamShape|BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthParamShape
 */
final class BetaClaudeTagBundleCredentialAuthParam implements ConverterSource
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
            'gcp_service_account_key' => BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthParam::class,
            'oauth2_jwt_bearer' => BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthParam::class,
        ];
    }

    /**
     * Constructs the variant whose `type` matches the given value, forwarding the remaining arguments to its own `with()`.
     *
     * @param list<BetaClaudeTagBundleCredentialHeaderParam|BetaClaudeTagBundleCredentialHeaderParamShape>|null $headers
     *
     * @return ($type is Type::BEARER|'bearer' ? BetaClaudeTagBundleCredentialBearerAuthParam : ($type is Type::BASIC|'basic' ? BetaClaudeTagBundleCredentialBasicAuthParam : ($type is Type::GCP_SERVICE_ACCOUNT_KEY|'gcp_service_account_key' ? BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthParam : ($type is Type::OAUTH2_JWT_BEARER|'oauth2_jwt_bearer' ? BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthParam : BetaClaudeTagBundleCredentialBearerAuthParam|BetaClaudeTagBundleCredentialBasicAuthParam|BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthParam|BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthParam))))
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
        ?string $privateKey = null,
        ?string $tokenEndpoint = null,
        ?int $jwtLifetimeSeconds = null,
    ): BetaClaudeTagBundleCredentialBearerAuthParam|BetaClaudeTagBundleCredentialBasicAuthParam|BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthParam|BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthParam {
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
            Type::GCP_SERVICE_ACCOUNT_KEY, 'gcp_service_account_key' => BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthParam::with(
                key: $key ?? throw new \ArgumentCountError('$key is required'),
                scope: $scope ?? throw new \ArgumentCountError(
                    '$scope is required'
                ),
                subject: $subject,
            ),
            Type::OAUTH2_JWT_BEARER, 'oauth2_jwt_bearer' => BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthParam::with(
                audience: $audience ?? throw new \ArgumentCountError(
                    '$audience is required'
                ),
                issuer: $issuer ?? throw new \ArgumentCountError(
                    '$issuer is required'
                ),
                privateKey: $privateKey ?? throw new \ArgumentCountError(
                    '$privateKey is required'
                ),
                tokenEndpoint: $tokenEndpoint ?? throw new \ArgumentCountError(
                    '$tokenEndpoint is required'
                ),
                jwtLifetimeSeconds: $jwtLifetimeSeconds,
                scope: $scope,
                subject: $subject,
            ),
            default => throw new \UnhandledMatchError(
                sprintf('Unhandled match case %s', var_export($type, true))
            ),
        };
    }
}
