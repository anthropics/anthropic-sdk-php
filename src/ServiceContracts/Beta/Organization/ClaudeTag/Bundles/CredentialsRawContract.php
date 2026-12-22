<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Organization\ClaudeTag\Bundles;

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
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagDeletedBundleCredential;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\CredentialCreateParams;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\CredentialDeleteParams;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\CredentialListParams;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\CredentialRetrieveParams;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\CredentialUpdateParams;
use Anthropic\Beta\Organization\ClaudeTag\ClaudeTagCredentialsNotEnabledException;
use Anthropic\Beta\Organization\ClaudeTag\ClaudeTagWritesNotEnabledException;
use Anthropic\Beta\Organization\ClaudeTag\ComplianceConfigurationRestrictedException;
use Anthropic\Beta\Organization\ClaudeTag\OrganizationLevelScopedAPIKeyRequiredException;
use Anthropic\Beta\Organization\ClaudeTag\SlackChannelSetUpSettingsConflictException;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface CredentialsRawContract
{
    /**
     * @api
     *
     * @param string $bundleID Path param: The Bundle's identifier, starting with `capp_`.
     * @param array<string,mixed>|CredentialCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaClaudeTagBundleCredential>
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
        array|CredentialCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $credentialID Path param: The credential's identifier, starting with `apc_`.
     * @param array<string,mixed>|CredentialRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaClaudeTagBundleCredential>
     *
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws APIException
     */
    public function retrieve(
        string $credentialID,
        array|CredentialRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $credentialID Path param: The credential's identifier, starting with `apc_`.
     * @param array<string,mixed>|CredentialUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaClaudeTagBundleCredential>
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
        array|CredentialUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $bundleID Path param: The Bundle's identifier, starting with `capp_`.
     * @param array<string,mixed>|CredentialListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<BetaClaudeTagBundleCredential>>
     *
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws APIException
     */
    public function list(
        string $bundleID,
        array|CredentialListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $credentialID Path param: The credential's identifier, starting with `apc_`.
     * @param array<string,mixed>|CredentialDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaClaudeTagDeletedBundleCredential>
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
        array|CredentialDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
