<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Organization\ClaudeTag\Bundles;

use Anthropic\Beta\BetaCMEKNotRuledOutException;
use Anthropic\Beta\BetaCMEKOperationUnsupportedException;
use Anthropic\Beta\BetaCredentialHostRestrictedException;
use Anthropic\Beta\BetaRemoteSessionsNotEnabledException;
use Anthropic\Beta\Organization\ClaudeTag\APIKeyScopeMissingException;
use Anthropic\Beta\Organization\ClaudeTag\BundleAttachmentNotSupportedException;
use Anthropic\Beta\Organization\ClaudeTag\BundleOnCallException;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\BetaClaudeTagBundleDomain;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\BetaClaudeTagDeletedBundleDomain;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\DomainCreateParams;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\DomainDeleteParams;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\DomainListParams;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\DomainRetrieveParams;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\DomainUpdateParams;
use Anthropic\Beta\Organization\ClaudeTag\ClaudeTagWritesNotEnabledException;
use Anthropic\Beta\Organization\ClaudeTag\ComplianceConfigurationRestrictedException;
use Anthropic\Beta\Organization\ClaudeTag\DomainAlreadyExistsException;
use Anthropic\Beta\Organization\ClaudeTag\DomainLimitExceededException;
use Anthropic\Beta\Organization\ClaudeTag\DomainReadOnlyException;
use Anthropic\Beta\Organization\ClaudeTag\OrganizationLevelScopedAPIKeyRequiredException;
use Anthropic\Beta\Organization\ClaudeTag\SlackChannelSetUpSettingsConflictException;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface DomainsRawContract
{
    /**
     * @api
     *
     * @param string $bundleID Path param: The Bundle's identifier, starting with `capp_`.
     * @param array<string,mixed>|DomainCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaClaudeTagBundleDomain>
     *
     * @throws BundleAttachmentNotSupportedException
     * @throws BundleOnCallException
     * @throws BetaCMEKNotRuledOutException
     * @throws BetaCMEKOperationUnsupportedException
     * @throws BetaCredentialHostRestrictedException
     * @throws DomainLimitExceededException
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws BetaRemoteSessionsNotEnabledException
     * @throws DomainAlreadyExistsException
     * @throws APIException
     */
    public function create(
        string $bundleID,
        array|DomainCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $domainID Path param: The Bundle Domain's identifier, starting with `apr_`.
     * @param array<string,mixed>|DomainRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaClaudeTagBundleDomain>
     *
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws APIException
     */
    public function retrieve(
        string $domainID,
        array|DomainRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $domainID Path param: The Bundle Domain's identifier, starting with `apr_`.
     * @param array<string,mixed>|DomainUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaClaudeTagBundleDomain>
     *
     * @throws BundleAttachmentNotSupportedException
     * @throws BundleOnCallException
     * @throws BetaCMEKNotRuledOutException
     * @throws BetaCMEKOperationUnsupportedException
     * @throws BetaCredentialHostRestrictedException
     * @throws DomainLimitExceededException
     * @throws DomainReadOnlyException
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws BetaRemoteSessionsNotEnabledException
     * @throws DomainAlreadyExistsException
     * @throws SlackChannelSetUpSettingsConflictException
     * @throws APIException
     */
    public function update(
        string $domainID,
        array|DomainUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $bundleID Path param: The Bundle's identifier, starting with `capp_`.
     * @param array<string,mixed>|DomainListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<BetaClaudeTagBundleDomain>>
     *
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws APIException
     */
    public function list(
        string $bundleID,
        array|DomainListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $domainID Path param: The Bundle Domain's identifier, starting with `apr_`.
     * @param array<string,mixed>|DomainDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaClaudeTagDeletedBundleDomain>
     *
     * @throws BundleAttachmentNotSupportedException
     * @throws BundleOnCallException
     * @throws DomainReadOnlyException
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws SlackChannelSetUpSettingsConflictException
     * @throws APIException
     */
    public function delete(
        string $domainID,
        array|DomainDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
