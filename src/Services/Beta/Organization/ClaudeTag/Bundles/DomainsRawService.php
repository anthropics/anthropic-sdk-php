<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization\ClaudeTag\Bundles;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\BetaCMEKNotRuledOutException;
use Anthropic\Beta\BetaCMEKOperationUnsupportedException;
use Anthropic\Beta\BetaCredentialHostRestrictedException;
use Anthropic\Beta\BetaRemoteSessionsNotEnabledException;
use Anthropic\Beta\Organization\ClaudeTag\APIKeyScopeMissingException;
use Anthropic\Beta\Organization\ClaudeTag\BundleAttachmentNotSupportedException;
use Anthropic\Beta\Organization\ClaudeTag\BundleOnCallException;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\BetaClaudeTagBundleDomain;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\BetaClaudeTagBundleDomainMatchParam;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\BetaClaudeTagBundleDomainMatchUpdate;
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
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\APICall;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Organization\ClaudeTag\Bundles\DomainsRawContract;

/**
 * @phpstan-import-type BetaClaudeTagBundleDomainActionShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\BetaClaudeTagBundleDomainAction
 * @phpstan-import-type BetaClaudeTagBundleDomainMatchParamShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\BetaClaudeTagBundleDomainMatchParam
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 * @phpstan-import-type BetaClaudeTagBundleDomainMatchUpdateShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\BetaClaudeTagBundleDomainMatchUpdate
 */
final class DomainsRawService implements DomainsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Allow or block requests in the sessions that can use a Bundle. In an Anthropic-hosted environment, this does not apply to Claude's fetch tool or to API requests and Git operations on GitHub. A Bundle attached closer to the channel can override a block. Allowing a named host covers only `GET`, `HEAD`, and `OPTIONS` by default and stops other methods that only the environment allowed. The request can be sent again after a timeout or a 5xx: it returns 409 if the Bundle Domain was stored.
     *
     * @param string $bundleID Path param: The Bundle's identifier, starting with `capp_`.
     * @param array{
     *   action: BetaClaudeTagBundleDomainActionShape,
     *   match: BetaClaudeTagBundleDomainMatchParam|BetaClaudeTagBundleDomainMatchParamShape,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|DomainCreateParams $params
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
    ): BaseResponse {
        [$parsed, $options] = DomainCreateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['betas' => 'anthropic-beta'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'v1/organizations/claude_tag/bundles/%1$s/domains', $bundleID,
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
                    name: 'anthropic.organization.claude_tag.bundles.domains.create',
                    route: '/v1/organizations/claude_tag/bundles/{bundle_id}/domains',
                    attributes: [
                        'anthropic.organization.claude_tag.bundle.id' => $bundleID,
                    ],
                    createdId: 'anthropic.organization.claude_tag.bundle.domain.id',
                ),
            ),
            convert: BetaClaudeTagBundleDomain::class,
        );
    }

    /**
     * @api
     *
     * Get one Bundle Domain.
     *
     * @param string $domainID Path param: The Bundle Domain's identifier, starting with `apr_`.
     * @param array{
     *   bundleID: string, betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>
     * }|DomainRetrieveParams $params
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
    ): BaseResponse {
        [$parsed, $options] = DomainRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );
        $bundleID = $parsed['bundleID'];
        unset($parsed['bundleID']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'v1/organizations/claude_tag/bundles/%1$s/domains/%2$s',
                $bundleID,
                $domainID,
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
                    name: 'anthropic.organization.claude_tag.bundles.domains.retrieve',
                    route: '/v1/organizations/claude_tag/bundles/{bundle_id}/domains/{domain_id}',
                    attributes: [
                        'anthropic.organization.claude_tag.bundle.id' => $bundleID,
                        'anthropic.organization.claude_tag.bundle.domain.id' => $domainID,
                    ],
                ),
            ),
            convert: BetaClaudeTagBundleDomain::class,
        );
    }

    /**
     * @api
     *
     * Change a Bundle Domain. It keeps its identifier. A field left out is unchanged, also inside `match`. A change of `action` must also send `ports`, `methods`, and `path_patterns`.
     *
     * @param string $domainID Path param: The Bundle Domain's identifier, starting with `apr_`.
     * @param array{
     *   bundleID: string,
     *   action?: BetaClaudeTagBundleDomainActionShape,
     *   match?: BetaClaudeTagBundleDomainMatchUpdate|BetaClaudeTagBundleDomainMatchUpdateShape,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|DomainUpdateParams $params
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
    ): BaseResponse {
        [$parsed, $options] = DomainUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $bundleID = $parsed['bundleID'];
        unset($parsed['bundleID']);
        $header_params = ['betas' => 'anthropic-beta'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'v1/organizations/claude_tag/bundles/%1$s/domains/%2$s',
                $bundleID,
                $domainID,
            ],
            headers: Util::array_transform_keys(
                array_intersect_key(
                    $parsed,
                    array_flip(array_keys($header_params)),
                ),
                $header_params,
            ),
            body: (object) array_diff_key(
                array_diff_key($parsed, array_flip(array_keys($header_params))),
                array_flip(['bundleID']),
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
                    name: 'anthropic.organization.claude_tag.bundles.domains.update',
                    route: '/v1/organizations/claude_tag/bundles/{bundle_id}/domains/{domain_id}',
                    attributes: [
                        'anthropic.organization.claude_tag.bundle.id' => $bundleID,
                        'anthropic.organization.claude_tag.bundle.domain.id' => $domainID,
                    ],
                ),
            ),
            convert: BetaClaudeTagBundleDomain::class,
        );
    }

    /**
     * @api
     *
     * List the hosts that a Bundle allows or blocks, newest first by `created_at`.
     *
     * @param string $bundleID Path param: The Bundle's identifier, starting with `capp_`.
     * @param array{
     *   limit?: int,
     *   page?: string,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|DomainListParams $params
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
    ): BaseResponse {
        [$parsed, $options] = DomainListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(['limit', 'page']);

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'v1/organizations/claude_tag/bundles/%1$s/domains', $bundleID,
            ],
            query: array_intersect_key($parsed, $query_params),
            headers: Util::array_transform_keys(
                $header_params,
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
                    name: 'anthropic.organization.claude_tag.bundles.domains.list',
                    route: '/v1/organizations/claude_tag/bundles/{bundle_id}/domains',
                    query: ['limit', 'page'],
                    attributes: [
                        'anthropic.organization.claude_tag.bundle.id' => $bundleID,
                    ],
                ),
            ),
            convert: BetaClaudeTagBundleDomain::class,
            page: PageCursor::class,
        );
    }

    /**
     * @api
     *
     * Delete a Bundle Domain. Requests that it allowed or blocked are then decided by what else covers them.
     *
     * @param string $domainID Path param: The Bundle Domain's identifier, starting with `apr_`.
     * @param array{
     *   bundleID: string, betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>
     * }|DomainDeleteParams $params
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
    ): BaseResponse {
        [$parsed, $options] = DomainDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );
        $bundleID = $parsed['bundleID'];
        unset($parsed['bundleID']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: [
                'v1/organizations/claude_tag/bundles/%1$s/domains/%2$s',
                $bundleID,
                $domainID,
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
                    name: 'anthropic.organization.claude_tag.bundles.domains.delete',
                    route: '/v1/organizations/claude_tag/bundles/{bundle_id}/domains/{domain_id}',
                    attributes: [
                        'anthropic.organization.claude_tag.bundle.id' => $bundleID,
                        'anthropic.organization.claude_tag.bundle.domain.id' => $domainID,
                    ],
                ),
            ),
            convert: BetaClaudeTagDeletedBundleDomain::class,
        );
    }
}
