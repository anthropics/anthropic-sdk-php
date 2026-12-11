<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization\ClaudeTag\Bundles;

use Anthropic\Beta\AnthropicBeta;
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
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\APICall;
use Anthropic\Core\Util;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Organization\ClaudeTag\Bundles\RepositoriesRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class RepositoriesRawService implements RepositoriesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Get the GitHub repositories a Bundle grants Claude write access or read-only access to, by their current names. Access to a personal account's repositories and access that Claude's GitHub App cannot use now are not returned.
     *
     * @param string $bundleID The Bundle's identifier, starting with `capp_`.
     * @param array{
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>
     * }|RepositoryRetrieveParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RepositoryRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'v1/organizations/claude_tag/bundles/%1$s/repositories',
                $bundleID,
            ],
            headers: Util::array_transform_keys(
                $parsed,
                ['betas' => 'anthropic-beta'],
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'experimental-claude-tag-2026-10-21',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withAPICall(
                new APICall(
                    name: 'anthropic.organization.claude_tag.bundles.repositories.retrieve',
                    route: '/v1/organizations/claude_tag/bundles/{bundle_id}/repositories',
                    attributes: [
                        'anthropic.organization.claude_tag.bundle.id' => $bundleID,
                    ],
                ),
            ),
            convert: BetaClaudeTagBundleRepositories::class,
        );
    }

    /**
     * @api
     *
     * Replace the GitHub repositories a Bundle grants Claude write access or read-only access to. A list left out is unchanged, and null or an empty list clears it. To move a repository from one list to the other, send both lists. An entry the list does not hold must be available to the organization. Access that a read does not return is left as it is, except that adding `owner/*` removes access to a repository that Claude's GitHub App no longer reaches in that GitHub organization. The later of two updates wins. Some Bundles are managed in claude.ai, and an update of one returns 400.
     *
     * @param string $bundleID Path param: The Bundle's identifier, starting with `capp_`.
     * @param array{
     *   readOnlyRepositories?: list<string>|null,
     *   repositories?: list<string>|null,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|RepositoryUpdateParams $params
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
    ): BaseResponse {
        [$parsed, $options] = RepositoryUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['betas' => 'anthropic-beta'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'v1/organizations/claude_tag/bundles/%1$s/repositories',
                $bundleID,
            ],
            headers: Util::array_transform_keys(
                array_intersect_key(
                    $parsed,
                    array_flip(array_keys($header_params)),
                ),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params)),
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'experimental-claude-tag-2026-10-21',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withAPICall(
                new APICall(
                    name: 'anthropic.organization.claude_tag.bundles.repositories.update',
                    route: '/v1/organizations/claude_tag/bundles/{bundle_id}/repositories',
                    attributes: [
                        'anthropic.organization.claude_tag.bundle.id' => $bundleID,
                    ],
                ),
            ),
            convert: BetaClaudeTagBundleRepositories::class,
        );
    }
}
