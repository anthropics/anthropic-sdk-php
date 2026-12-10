<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization\Apps;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaProjectTagKey;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\ProjectTagKeyListParams;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\ProjectTagKeyRetrieveParams;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\ApiCallInfo;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;
use Anthropic\ServiceContracts\Beta\Organization\Apps\ProjectTagKeysRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class ProjectTagKeysRawService implements ProjectTagKeysRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Retrieve a tag key, archived or not.
     *
     * **Accepted credentials:** an organization-level Admin API key with the `read:project_tags` scope.
     *
     * Every request must include the beta header `anthropic-beta: ce-project-tags-2026-10-09`. The SDKs and the `ant` CLI send it for you. A request without it, or from an organization that doesn't have access to project tags, returns `404`. The Admin API for project tags is in beta for eligible Claude Enterprise organizations. See [Before you begin](/docs/en/manage-claude/project-tags#before-you-begin).
     *
     * @param string $projectTagKeyID ID of the tag key (prefixed `tkey_`).
     * @param array{
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>
     * }|ProjectTagKeyRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaProjectTagKey>
     *
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function retrieve(
        string $projectTagKeyID,
        array|ProjectTagKeyRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ProjectTagKeyRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'v1/organizations/apps/project_tag_keys/%1$s', $projectTagKeyID,
            ],
            headers: Util::array_transform_keys(
                $parsed,
                ['betas' => 'anthropic-beta'],
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'ce-project-tags-2026-10-09',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.organization.apps.project_tag_keys.retrieve',
                    route: '/v1/organizations/apps/project_tag_keys/{project_tag_key_id}',
                    attributes: [
                        'anthropic.organization.app.project_tag_key.id' => $projectTagKeyID,
                    ],
                ),
            ),
            convert: BetaProjectTagKey::class,
        );
    }

    /**
     * @api
     *
     * List the organization's tag keys, newest first.
     *
     * **Accepted credentials:** an organization-level Admin API key with the `read:project_tags` scope.
     *
     * Every request must include the beta header `anthropic-beta: ce-project-tags-2026-10-09`. The SDKs and the `ant` CLI send it for you. A request without it, or from an organization that doesn't have access to project tags, returns `404`. The Admin API for project tags is in beta for eligible Claude Enterprise organizations. See [Before you begin](/docs/en/manage-claude/project-tags#before-you-begin).
     *
     * @param array{
     *   includeArchived?: bool,
     *   limit?: int,
     *   page?: string|null,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|ProjectTagKeyListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<BetaProjectTagKey>>
     *
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function list(
        array|ProjectTagKeyListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ProjectTagKeyListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(['includeArchived', 'limit', 'page']);

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/organizations/apps/project_tag_keys',
            query: Util::array_transform_keys(
                array_intersect_key($parsed, $query_params),
                ['includeArchived' => 'include_archived'],
            ),
            headers: Util::array_transform_keys(
                $header_params,
                ['betas' => 'anthropic-beta'],
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'ce-project-tags-2026-10-09',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.organization.apps.project_tag_keys.list',
                    route: '/v1/organizations/apps/project_tag_keys',
                    query: ['include_archived', 'limit', 'page'],
                ),
            ),
            convert: BetaProjectTagKey::class,
            page: PageCursor::class,
        );
    }
}
