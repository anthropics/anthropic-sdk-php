<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Organization\ClaudeTag\Bundles;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\BetaCMEKNotRuledOutException;
use Anthropic\Beta\BetaCMEKOperationUnsupportedException;
use Anthropic\Beta\BetaCredentialAlreadyExistsException;
use Anthropic\Beta\BetaCredentialAuthRequiredException;
use Anthropic\Beta\BetaCredentialHostInUseException;
use Anthropic\Beta\BetaCredentialHostNotAllowedException;
use Anthropic\Beta\BetaCredentialHostRestrictedException;
use Anthropic\Beta\BetaCredentialLimitExceededException;
use Anthropic\Beta\BetaCredentialReadOnlyException;
use Anthropic\Beta\BetaRemoteSessionsNotEnabledException;
use Anthropic\Beta\Organization\ClaudeTag\APIKeyScopeMissingException;
use Anthropic\Beta\Organization\ClaudeTag\BundleAttachmentNotSupportedException;
use Anthropic\Beta\Organization\ClaudeTag\BundleOnCallException;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredential;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialBasicAuthParam;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialBearerAuthParam;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthParam;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthUpdate;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthParam;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthUpdate;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagDeletedBundleCredential;
use Anthropic\Beta\Organization\ClaudeTag\ClaudeTagCredentialsNotEnabledException;
use Anthropic\Beta\Organization\ClaudeTag\ClaudeTagWritesNotEnabledException;
use Anthropic\Beta\Organization\ClaudeTag\ComplianceConfigurationRestrictedException;
use Anthropic\Beta\Organization\ClaudeTag\OrganizationLevelScopedAPIKeyRequiredException;
use Anthropic\Beta\Organization\ClaudeTag\SlackChannelSetUpSettingsConflictException;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type BetaClaudeTagBundleCredentialAuthParamShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialAuthParam
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 * @phpstan-import-type BetaClaudeTagBundleCredentialAuthUpdateShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialAuthUpdate
 */
interface CredentialsContract
{
    /**
     * @api
     *
     * @param string $bundleID Path param: The Bundle's identifier, starting with `capp_`.
     * @param list<string> $allowedHosts Body param: The hosts to send the credential to. 1 to 100 entries. An entry is a hostname, or `*.` followed by a domain.
     * @param BetaClaudeTagBundleCredentialAuthParamShape $auth Body param: How the credential authenticates.
     * @param string $displayName Body param: A single-line name, up to 255 characters.
     * @param list<string>|null $pathPrefixes Body param: The starts of the paths to send the credential to. Up to 8 entries of up to 128 bytes, each starting with `/`. Null or an empty list allows every path.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `experimental-claude-tag-2026-10-21` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws BundleAttachmentNotSupportedException
     * @throws BundleOnCallException
     * @throws BetaCMEKNotRuledOutException
     * @throws BetaCMEKOperationUnsupportedException
     * @throws BetaCredentialAuthRequiredException
     * @throws BetaCredentialHostNotAllowedException
     * @throws BetaCredentialHostRestrictedException
     * @throws BetaCredentialLimitExceededException
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws BetaRemoteSessionsNotEnabledException
     * @throws BetaCredentialAlreadyExistsException
     * @throws BetaCredentialHostInUseException
     * @throws APIException
     */
    public function create(
        string $bundleID,
        array $allowedHosts,
        BetaClaudeTagBundleCredentialBearerAuthParam|array|BetaClaudeTagBundleCredentialBasicAuthParam|BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthParam|BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthParam $auth,
        string $displayName,
        ?array $pathPrefixes = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): BetaClaudeTagBundleCredential;

    /**
     * @api
     *
     * @param string $credentialID Path param: The credential's identifier, starting with `apc_`.
     * @param string $bundleID Path param: The Bundle's identifier, starting with `capp_`.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `experimental-claude-tag-2026-10-21` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws APIException
     */
    public function retrieve(
        string $credentialID,
        string $bundleID,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): BetaClaudeTagBundleCredential;

    /**
     * @api
     *
     * @param string $credentialID Path param: The credential's identifier, starting with `apc_`.
     * @param string $bundleID Path param: The Bundle's identifier, starting with `capp_`.
     * @param list<string> $allowedHosts Body param: The hosts to send the credential to, as the whole list. 1 to 100 entries. An entry is a hostname, or `*.` followed by a domain.
     * @param BetaClaudeTagBundleCredentialAuthUpdateShape $auth Body param: How the credential authenticates. Its `type` must match the credential's. For `bearer` and `basic`, it replaces the whole object. For `gcp_service_account_key` and `oauth2_jwt_bearer`, a field left out is unchanged.
     * @param string $displayName Body param: A single-line name, up to 255 characters.
     * @param list<string>|null $pathPrefixes Body param: The starts of the paths to send the credential to, as the whole list. Up to 8 entries of up to 128 bytes, each starting with `/`. Null or an empty list allows every path.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `experimental-claude-tag-2026-10-21` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws BundleAttachmentNotSupportedException
     * @throws BundleOnCallException
     * @throws BetaCMEKNotRuledOutException
     * @throws BetaCMEKOperationUnsupportedException
     * @throws BetaCredentialAuthRequiredException
     * @throws BetaCredentialHostNotAllowedException
     * @throws BetaCredentialHostRestrictedException
     * @throws BetaCredentialLimitExceededException
     * @throws BetaCredentialReadOnlyException
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws BetaRemoteSessionsNotEnabledException
     * @throws BetaCredentialAlreadyExistsException
     * @throws BetaCredentialHostInUseException
     * @throws SlackChannelSetUpSettingsConflictException
     * @throws APIException
     */
    public function update(
        string $credentialID,
        string $bundleID,
        ?array $allowedHosts = null,
        BetaClaudeTagBundleCredentialBearerAuthParam|array|BetaClaudeTagBundleCredentialBasicAuthParam|BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthUpdate|BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthUpdate|null $auth = null,
        ?string $displayName = null,
        ?array $pathPrefixes = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): BetaClaudeTagBundleCredential;

    /**
     * @api
     *
     * @param string $bundleID Path param: The Bundle's identifier, starting with `capp_`.
     * @param int $limit Query param: Number of items to return per page, between 1 and 100. Defaults to 20.
     * @param string $page Query param: Opaque cursor from a previous response's `next_page`.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `experimental-claude-tag-2026-10-21` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @return PageCursor<BetaClaudeTagBundleCredential>
     *
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws APIException
     */
    public function list(
        string $bundleID,
        ?int $limit = null,
        ?string $page = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): PageCursor;

    /**
     * @api
     *
     * @param string $credentialID Path param: The credential's identifier, starting with `apc_`.
     * @param string $bundleID Path param: The Bundle's identifier, starting with `capp_`.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `experimental-claude-tag-2026-10-21` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws BundleAttachmentNotSupportedException
     * @throws BundleOnCallException
     * @throws BetaCredentialReadOnlyException
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagCredentialsNotEnabledException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws SlackChannelSetUpSettingsConflictException
     * @throws APIException
     */
    public function delete(
        string $credentialID,
        string $bundleID,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): BetaClaudeTagDeletedBundleCredential;
}
