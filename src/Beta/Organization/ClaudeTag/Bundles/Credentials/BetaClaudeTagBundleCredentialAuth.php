<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * How a credential authenticates. A response can have a type that is not listed here.
 *
 * @phpstan-import-type BetaClaudeTagBundleCredentialBearerAuthShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialBearerAuth
 * @phpstan-import-type BetaClaudeTagBundleCredentialBasicAuthShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialBasicAuth
 * @phpstan-import-type BetaClaudeTagBundleCredentialAnthropicOIDCAuthShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialAnthropicOIDCAuth
 * @phpstan-import-type BetaClaudeTagBundleCredentialAWSSigV4AuthShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialAWSSigV4Auth
 * @phpstan-import-type BetaClaudeTagBundleCredentialBodyParamAuthShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialBodyParamAuth
 * @phpstan-import-type BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuth
 * @phpstan-import-type BetaClaudeTagBundleCredentialMCPOAuthAuthShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialMCPOAuthAuth
 * @phpstan-import-type BetaClaudeTagBundleCredentialOAuth2AuthorizationCodeAuthShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialOAuth2AuthorizationCodeAuth
 * @phpstan-import-type BetaClaudeTagBundleCredentialOAuth2ClientCredentialsAuthShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialOAuth2ClientCredentialsAuth
 * @phpstan-import-type BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialOAuth2JWTBearerAuth
 * @phpstan-import-type BetaClaudeTagBundleCredentialGCPIAPAuthShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialGCPIAPAuth
 *
 * @phpstan-type BetaClaudeTagBundleCredentialAuthVariants = BetaClaudeTagBundleCredentialBearerAuth|BetaClaudeTagBundleCredentialBasicAuth|BetaClaudeTagBundleCredentialAnthropicOIDCAuth|BetaClaudeTagBundleCredentialAWSSigV4Auth|BetaClaudeTagBundleCredentialBodyParamAuth|BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuth|BetaClaudeTagBundleCredentialMCPOAuthAuth|BetaClaudeTagBundleCredentialOAuth2AuthorizationCodeAuth|BetaClaudeTagBundleCredentialOAuth2ClientCredentialsAuth|BetaClaudeTagBundleCredentialOAuth2JWTBearerAuth|BetaClaudeTagBundleCredentialGCPIAPAuth
 * @phpstan-type BetaClaudeTagBundleCredentialAuthShape = BetaClaudeTagBundleCredentialAuthVariants|BetaClaudeTagBundleCredentialBearerAuthShape|BetaClaudeTagBundleCredentialBasicAuthShape|BetaClaudeTagBundleCredentialAnthropicOIDCAuthShape|BetaClaudeTagBundleCredentialAWSSigV4AuthShape|BetaClaudeTagBundleCredentialBodyParamAuthShape|BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthShape|BetaClaudeTagBundleCredentialMCPOAuthAuthShape|BetaClaudeTagBundleCredentialOAuth2AuthorizationCodeAuthShape|BetaClaudeTagBundleCredentialOAuth2ClientCredentialsAuthShape|BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthShape|BetaClaudeTagBundleCredentialGCPIAPAuthShape
 */
final class BetaClaudeTagBundleCredentialAuth implements ConverterSource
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
            'bearer' => BetaClaudeTagBundleCredentialBearerAuth::class,
            'basic' => BetaClaudeTagBundleCredentialBasicAuth::class,
            'anthropic_oidc' => BetaClaudeTagBundleCredentialAnthropicOIDCAuth::class,
            'aws_sigv4' => BetaClaudeTagBundleCredentialAWSSigV4Auth::class,
            'body_param' => BetaClaudeTagBundleCredentialBodyParamAuth::class,
            'gcp_service_account_key' => BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuth::class,
            'mcp_oauth' => BetaClaudeTagBundleCredentialMCPOAuthAuth::class,
            'oauth2_authorization_code' => BetaClaudeTagBundleCredentialOAuth2AuthorizationCodeAuth::class,
            'oauth2_client_credentials' => BetaClaudeTagBundleCredentialOAuth2ClientCredentialsAuth::class,
            'oauth2_jwt_bearer' => BetaClaudeTagBundleCredentialOAuth2JWTBearerAuth::class,
            'gcp_iap' => BetaClaudeTagBundleCredentialGCPIAPAuth::class,
        ];
    }
}
