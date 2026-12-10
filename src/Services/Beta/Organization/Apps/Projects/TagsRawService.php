<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization\Apps\Projects;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\Apps\Projects\Tags\BetaProjectTags;
use Anthropic\Beta\Organization\Apps\Projects\Tags\TagRetrieveParams;
use Anthropic\Beta\Organization\Apps\Projects\Tags\TagUpdateParams;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTagKeyArchivedException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTagValueArchivedException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTagValueNotOnListException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaTooManyUnlistedTagValuesException;
use Anthropic\Beta\Organization\Apps\ProjectTagKeys\BetaUnknownTagKeyException;
use Anthropic\Beta\Organization\BetaInvalidTagValueException;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\ApiCallInfo;
use Anthropic\Core\Util;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;
use Anthropic\ServiceContracts\Beta\Organization\Apps\Projects\TagsRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class TagsRawService implements TagsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Retrieve a project's tags.
     *
     * Not every project can have tags. See [Which projects can have tags](/docs/en/manage-claude/project-tags#which-projects-can-have-tags).
     *
     * **Accepted credentials:** an organization-level Admin API key with the `read:project_tags` scope.
     *
     * Every request must include the beta header `anthropic-beta: ce-project-tags-2026-10-09`. The SDKs and the `ant` CLI send it for you. A request without it, or from an organization that doesn't have access to project tags, returns `404`. The Admin API for project tags is in beta for eligible Claude Enterprise organizations. See [Before you begin](/docs/en/manage-claude/project-tags#before-you-begin).
     *
     * @param string $claudeProjectID ID of the project. Treat it as an opaque string. These endpoints don't list projects. To get the ID, see [Find a project's ID](/docs/en/manage-claude/project-tags#find-a-projects-id).
     * @param array{
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>
     * }|TagRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaProjectTags>
     *
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function retrieve(
        string $claudeProjectID,
        array|TagRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = TagRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'v1/organizations/apps/projects/%1$s/tags', $claudeProjectID,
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
                    name: 'anthropic.organization.apps.projects.tags.retrieve',
                    route: '/v1/organizations/apps/projects/{claude_project_id}/tags',
                    attributes: [
                        'anthropic.organization.app.project.id' => $claudeProjectID,
                    ],
                ),
            ),
            convert: BetaProjectTags::class,
        );
    }

    /**
     * @api
     *
     * Set or remove a project's tags, merging the changes into the tags it has. Values for keys you don't name are kept.
     *
     * Not every project can have tags. See [Which projects can have tags](/docs/en/manage-claude/project-tags#which-projects-can-have-tags).
     *
     * A tag set with an upgraded project's classic ID stays on the classic project and doesn't reach the upgraded project.
     *
     * On the project that the request names, all of the changes apply, or none do. A project can have values for at most 16 tag keys, archived keys included. The limit applies to the result, so one request can remove a tag and add another.
     *
     * **Accepted credentials:** an organization-level Admin API key with the `write:project_tags` scope.
     *
     * Every request must include the beta header `anthropic-beta: ce-project-tags-2026-10-09`. The SDKs and the `ant` CLI send it for you. A request without it, or from an organization that doesn't have access to project tags, returns `404`. The Admin API for project tags is in beta for eligible Claude Enterprise organizations. See [Before you begin](/docs/en/manage-claude/project-tags#before-you-begin).
     *
     * A write that returns `503` may have applied. Retrying it is safe.
     *
     * @param string $claudeProjectID Path param: ID of the project. Treat it as an opaque string. These endpoints don't list projects. To get the ID, see [Find a project's ID](/docs/en/manage-claude/project-tags#find-a-projects-id).
     * @param array{
     *   tags: array<string,string|null>,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|TagUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaProjectTags>
     *
     * @throws BetaInvalidTagValueException
     * @throws BetaTagKeyArchivedException
     * @throws BetaTagValueArchivedException
     * @throws BetaTagValueNotOnListException
     * @throws BetaTooManyUnlistedTagValuesException
     * @throws BetaUnknownTagKeyException
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function update(
        string $claudeProjectID,
        array|TagUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = TagUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['betas' => 'anthropic-beta'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'v1/organizations/apps/projects/%1$s/tags', $claudeProjectID,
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
                    name: 'anthropic.organization.apps.projects.tags.update',
                    route: '/v1/organizations/apps/projects/{claude_project_id}/tags',
                    attributes: [
                        'anthropic.organization.app.project.id' => $claudeProjectID,
                    ],
                ),
            ),
            convert: BetaProjectTags::class,
        );
    }
}
