<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Organization\ClaudeTag\Bundles;

use Anthropic\Beta\BetaCMEKNotRuledOutException;
use Anthropic\Beta\BetaCMEKOperationUnsupportedException;
use Anthropic\Beta\BetaRemoteSessionsNotEnabledException;
use Anthropic\Beta\Organization\ClaudeTag\APIKeyScopeMissingException;
use Anthropic\Beta\Organization\ClaudeTag\BundleAttachmentNotSupportedException;
use Anthropic\Beta\Organization\ClaudeTag\BundleOnCallException;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Repositories\BetaClaudeTagBundleRepositories;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Repositories\RepositoryRetrieveParams;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Repositories\RepositoryUpdateParams;
use Anthropic\Beta\Organization\ClaudeTag\ClaudeTagWritesNotEnabledException;
use Anthropic\Beta\Organization\ClaudeTag\ComplianceConfigurationRestrictedException;
use Anthropic\Beta\Organization\ClaudeTag\OrganizationLevelScopedAPIKeyRequiredException;
use Anthropic\Beta\Organization\ClaudeTag\RepositoryLimitExceededException;
use Anthropic\Beta\Organization\ClaudeTag\RepositoryNotAvailableException;
use Anthropic\Beta\Organization\ClaudeTag\RepositoryReadOnlyException;
use Anthropic\Beta\Organization\ClaudeTag\RepositoryRenamedException;
use Anthropic\Beta\Organization\ClaudeTag\RepositoryWritableException;
use Anthropic\Beta\Organization\ClaudeTag\SlackChannelSetUpSettingsConflictException;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface RepositoriesRawContract
{
    /**
     * @api
     *
     * @param string $bundleID The Bundle's identifier, starting with `capp_`.
     * @param array<string,mixed>|RepositoryRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaClaudeTagBundleRepositories>
     *
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws APIException
     */
    public function retrieve(
        string $bundleID,
        array|RepositoryRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $bundleID Path param: The Bundle's identifier, starting with `capp_`.
     * @param array<string,mixed>|RepositoryUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaClaudeTagBundleRepositories>
     *
     * @throws BundleAttachmentNotSupportedException
     * @throws BundleOnCallException
     * @throws BetaCMEKNotRuledOutException
     * @throws BetaCMEKOperationUnsupportedException
     * @throws RepositoryLimitExceededException
     * @throws RepositoryNotAvailableException
     * @throws RepositoryReadOnlyException
     * @throws RepositoryRenamedException
     * @throws RepositoryWritableException
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws BetaRemoteSessionsNotEnabledException
     * @throws SlackChannelSetUpSettingsConflictException
     * @throws APIException
     */
    public function update(
        string $bundleID,
        array|RepositoryUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
