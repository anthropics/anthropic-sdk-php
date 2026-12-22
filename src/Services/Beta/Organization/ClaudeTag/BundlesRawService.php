<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization\ClaudeTag;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\BetaCMEKNotRuledOutException;
use Anthropic\Beta\BetaCMEKOperationUnsupportedException;
use Anthropic\Beta\BetaRemoteSessionsNotEnabledException;
use Anthropic\Beta\Organization\ClaudeTag\APIKeyScopeMissingException;
use Anthropic\Beta\Organization\ClaudeTag\BundleAttachmentNotSupportedException;
use Anthropic\Beta\Organization\ClaudeTag\BundleLimitExceededException;
use Anthropic\Beta\Organization\ClaudeTag\BundleOnCallException;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\BetaClaudeTagBundle;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\BundleCreateParams;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\BundleListParams;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\BundleRetrieveParams;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\BundleUpdateParams;
use Anthropic\Beta\Organization\ClaudeTag\ClaudeTagWritesNotEnabledException;
use Anthropic\Beta\Organization\ClaudeTag\ComplianceConfigurationRestrictedException;
use Anthropic\Beta\Organization\ClaudeTag\OrganizationLevelScopedAPIKeyRequiredException;
use Anthropic\Beta\Organization\ClaudeTag\SlackChannelSetUpSettingsConflictException;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\APICall;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Organization\ClaudeTag\BundlesRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class BundlesRawService implements BundlesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Create a Bundle. The new Bundle grants nothing and is not attached to anything. Two Bundles can have the same `display_name`, so sending the request again creates a second Bundle. After a timeout or a 5xx error, wait briefly, then list the Bundles before you send the request again. The request returns 400 if the organization already has 400 or more Bundles.
     *
     * @param array{
     *   displayName: string,
     *   description?: string|null,
     *   instructions?: string|null,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|BundleCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaClaudeTagBundle>
     *
     * @throws BundleLimitExceededException
     * @throws BetaCMEKNotRuledOutException
     * @throws BetaCMEKOperationUnsupportedException
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws BetaRemoteSessionsNotEnabledException
     * @throws APIException
     */
    public function create(
        array|BundleCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BundleCreateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['betas' => 'anthropic-beta'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'v1/organizations/claude_tag/bundles',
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
                    name: 'anthropic.organization.claude_tag.bundles.create',
                    route: '/v1/organizations/claude_tag/bundles',
                    createdId: 'anthropic.organization.claude_tag.bundle.id',
                ),
            ),
            convert: BetaClaudeTagBundle::class,
        );
    }

    /**
     * @api
     *
     * Get one Bundle. What the Bundle grants is not returned. Get Bundle Plugins, Get Bundle Repositories, List Bundle Credentials, and List Bundle Domains return its Plugins, repositories, credentials (without any secret), and domains.
     *
     * @param string $bundleID The Bundle's identifier, starting with `capp_`.
     * @param array{
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>
     * }|BundleRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaClaudeTagBundle>
     *
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws APIException
     */
    public function retrieve(
        string $bundleID,
        array|BundleRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BundleRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/organizations/claude_tag/bundles/%1$s', $bundleID],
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
                    name: 'anthropic.organization.claude_tag.bundles.retrieve',
                    route: '/v1/organizations/claude_tag/bundles/{bundle_id}',
                    attributes: [
                        'anthropic.organization.claude_tag.bundle.id' => $bundleID,
                    ],
                ),
            ),
            convert: BetaClaudeTagBundle::class,
        );
    }

    /**
     * @api
     *
     * Change a Bundle's name, description, or instructions. The update is partial: a field left out is unchanged. To clear `description` or `instructions`, send null or an empty string. The later of two updates wins. Sessions that start after the change use the new instructions; sessions already running keep the ones they started with. Some Bundles are managed in claude.ai, and an update of one returns 400.
     *
     * @param string $bundleID Path param: The Bundle's identifier, starting with `capp_`.
     * @param array{
     *   description?: string|null,
     *   displayName?: string,
     *   instructions?: string|null,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|BundleUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaClaudeTagBundle>
     *
     * @throws BundleAttachmentNotSupportedException
     * @throws BundleOnCallException
     * @throws BetaCMEKNotRuledOutException
     * @throws BetaCMEKOperationUnsupportedException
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
        array|BundleUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BundleUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['betas' => 'anthropic-beta'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/organizations/claude_tag/bundles/%1$s', $bundleID],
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
                    name: 'anthropic.organization.claude_tag.bundles.update',
                    route: '/v1/organizations/claude_tag/bundles/{bundle_id}',
                    attributes: [
                        'anthropic.organization.claude_tag.bundle.id' => $bundleID,
                    ],
                ),
            ),
            convert: BetaClaudeTagBundle::class,
        );
    }

    /**
     * @api
     *
     * List the organization's Bundles, newest first by `created_at`. A Bundle that Claude Tag manages for itself is not listed.
     *
     * @param array{
     *   limit?: int,
     *   page?: string,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|BundleListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<BetaClaudeTagBundle>>
     *
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws APIException
     */
    public function list(
        array|BundleListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BundleListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(['limit', 'page']);

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/organizations/claude_tag/bundles',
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
                    name: 'anthropic.organization.claude_tag.bundles.list',
                    route: '/v1/organizations/claude_tag/bundles',
                    query: ['limit', 'page'],
                ),
            ),
            convert: BetaClaudeTagBundle::class,
            page: PageCursor::class,
        );
    }
}
