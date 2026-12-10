<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization\Apps\ProjectTagKeys;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTagKeyArchivedException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTagKeyNotListException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTooManyListedTagValuesException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\Values\BetaProjectTagValue;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\Values\ValueCreateParams;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\Values\ValueListParams;
use Anthropic\Beta\Organization\BetaInvalidTagValueException;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\ApiCallInfo;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;
use Anthropic\ServiceContracts\Beta\Organization\Apps\ProjectTagKeys\ValuesRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class ValuesRawService implements ValuesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Add a value to a tag key's list. A value that's already on the list is returned unchanged. If it's archived, it stays archived, so check `archived_at` in the response.
     *
     * If the key's `allow_any_value` is `true`, the request returns a `400` with error code `tag_key_not_list`. If the key is archived, it returns a `400` with error code `tag_key_archived`.
     *
     * **Accepted credentials:** an organization-level Admin API key with the `write:project_tags` scope.
     *
     * Every request must include the beta header `anthropic-beta: ce-project-tags-2026-10-09`. The SDKs and the `ant` CLI send it for you. A request without it, or from an organization that doesn't have access to project tags, returns `404`. The Admin API for project tags is in beta for eligible Claude Enterprise organizations. See [Before you begin](/docs/en/manage-claude/project-tags#before-you-begin).
     *
     * A write that returns `503` may have applied. Retrying it is safe.
     *
     * @param string $projectTagKeyID Path param: ID of the tag key (prefixed `tkey_`).
     * @param array{
     *   value: string, betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>
     * }|ValueCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaProjectTagValue>
     *
     * @throws BetaInvalidTagValueException
     * @throws BetaTagKeyArchivedException
     * @throws BetaTagKeyNotListException
     * @throws BetaTooManyListedTagValuesException
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function create(
        string $projectTagKeyID,
        array|ValueCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ValueCreateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['betas' => 'anthropic-beta'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'v1/organizations/apps/project_tag_keys/%1$s/values',
                $projectTagKeyID,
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
                        'anthropic-beta' => 'ce-project-tags-2026-10-09',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.organization.apps.project_tag_keys.values.create',
                    route: '/v1/organizations/apps/project_tag_keys/{project_tag_key_id}/values',
                    attributes: [
                        'anthropic.organization.app.project_tag_key.id' => $projectTagKeyID,
                    ],
                ),
            ),
            convert: BetaProjectTagValue::class,
        );
    }

    /**
     * @api
     *
     * List the values on a tag key's list, ordered by their lower-case form.
     *
     * If the key's `allow_any_value` is `true`, the request returns a `400` with error code `tag_key_not_list`, even if the key still has a list from before it was switched to allow any value.
     *
     * **Accepted credentials:** an organization-level Admin API key with the `read:project_tags` scope.
     *
     * Every request must include the beta header `anthropic-beta: ce-project-tags-2026-10-09`. The SDKs and the `ant` CLI send it for you. A request without it, or from an organization that doesn't have access to project tags, returns `404`. The Admin API for project tags is in beta for eligible Claude Enterprise organizations. See [Before you begin](/docs/en/manage-claude/project-tags#before-you-begin).
     *
     * @param string $projectTagKeyID Path param: ID of the tag key (prefixed `tkey_`).
     * @param array{
     *   includeArchived?: bool,
     *   limit?: int,
     *   page?: string|null,
     *   prefix?: string|null,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|ValueListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<BetaProjectTagValue>>
     *
     * @throws BetaTagKeyNotListException
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function list(
        string $projectTagKeyID,
        array|ValueListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ValueListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(
            ['includeArchived', 'limit', 'page', 'prefix']
        );

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'v1/organizations/apps/project_tag_keys/%1$s/values',
                $projectTagKeyID,
            ],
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
                    name: 'anthropic.organization.apps.project_tag_keys.values.list',
                    route: '/v1/organizations/apps/project_tag_keys/{project_tag_key_id}/values',
                    query: ['include_archived', 'limit', 'page', 'prefix'],
                    attributes: [
                        'anthropic.organization.app.project_tag_key.id' => $projectTagKeyID,
                    ],
                ),
            ),
            convert: BetaProjectTagValue::class,
            page: PageCursor::class,
        );
    }
}
