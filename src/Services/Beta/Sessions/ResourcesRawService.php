<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Sessions;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Sessions\Resources\ManagedAgentsDeleteSessionResource;
use Anthropic\Beta\Sessions\Resources\ManagedAgentsFileResource;
use Anthropic\Beta\Sessions\Resources\ManagedAgentsGitHubRepositoryResource;
use Anthropic\Beta\Sessions\Resources\ManagedAgentsMemoryStoreResource;
use Anthropic\Beta\Sessions\Resources\ManagedAgentsSessionResource;
use Anthropic\Beta\Sessions\Resources\ResourceAddParams;
use Anthropic\Beta\Sessions\Resources\ResourceDeleteParams;
use Anthropic\Beta\Sessions\Resources\ResourceGetResponse;
use Anthropic\Beta\Sessions\Resources\ResourceListParams;
use Anthropic\Beta\Sessions\Resources\ResourceRetrieveParams;
use Anthropic\Beta\Sessions\Resources\ResourceUpdateParams;
use Anthropic\Beta\Sessions\Resources\ResourceUpdateResponse;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\ApiCallInfo;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Sessions\ResourcesRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class ResourcesRawService implements ResourcesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Get Session Resource
     *
     * @param string $resourceID Path param
     * @param array{
     *   sessionID: string,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     *   workspaceID?: string,
     * }|ResourceRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsGitHubRepositoryResource|ManagedAgentsFileResource|ManagedAgentsMemoryStoreResource>
     *
     * @throws APIException
     */
    public function retrieve(
        string $resourceID,
        array|ResourceRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ResourceRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );
        $sessionID = $parsed['sessionID'];
        unset($parsed['sessionID']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/sessions/%1$s/resources/%2$s', $sessionID, $resourceID],
            headers: Util::array_transform_keys(
                $parsed,
                [
                    'betas' => 'anthropic-beta',
                    'workspaceID' => 'anthropic-workspace-id',
                ],
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'managed-agents-2026-04-01',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.sessions.resources.retrieve',
                    route: '/v1/sessions/{session_id}/resources/{resource_id}',
                    attributes: [
                        'anthropic.session.id' => $sessionID,
                        'anthropic.session.resource.id' => $resourceID,
                    ],
                ),
            ),
            convert: ResourceGetResponse::class,
        );
    }

    /**
     * @api
     *
     * Update Session Resource
     *
     * @param string $resourceID Path param
     * @param array{
     *   sessionID: string,
     *   authorizationToken: string,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     *   workspaceID?: string,
     * }|ResourceUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsGitHubRepositoryResource|ManagedAgentsFileResource|ManagedAgentsMemoryStoreResource>
     *
     * @throws APIException
     */
    public function update(
        string $resourceID,
        array|ResourceUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ResourceUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $sessionID = $parsed['sessionID'];
        unset($parsed['sessionID']);
        $header_params = [
            'betas' => 'anthropic-beta',
            'workspaceID' => 'anthropic-workspace-id',
        ];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/sessions/%1$s/resources/%2$s', $sessionID, $resourceID],
            headers: Util::array_transform_keys(
                array_intersect_key(
                    $parsed,
                    array_flip(array_keys($header_params)),
                ),
                $header_params,
            ),
            body: (object) array_diff_key(
                array_diff_key($parsed, array_flip(array_keys($header_params))),
                array_flip(['sessionID']),
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'managed-agents-2026-04-01',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.sessions.resources.update',
                    route: '/v1/sessions/{session_id}/resources/{resource_id}',
                    attributes: [
                        'anthropic.session.id' => $sessionID,
                        'anthropic.session.resource.id' => $resourceID,
                    ],
                ),
            ),
            convert: ResourceUpdateResponse::class,
        );
    }

    /**
     * @api
     *
     * List Session Resources
     *
     * @param string $sessionID Path param
     * @param array{
     *   limit?: int,
     *   page?: string,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     *   workspaceID?: string,
     * }|ResourceListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<ManagedAgentsGitHubRepositoryResource|ManagedAgentsFileResource|ManagedAgentsMemoryStoreResource>>
     *
     * @throws APIException
     */
    public function list(
        string $sessionID,
        array|ResourceListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ResourceListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(['limit', 'page']);

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/sessions/%1$s/resources', $sessionID],
            query: array_intersect_key($parsed, $query_params),
            headers: Util::array_transform_keys(
                $header_params,
                [
                    'betas' => 'anthropic-beta',
                    'workspaceID' => 'anthropic-workspace-id',
                ],
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'managed-agents-2026-04-01',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.sessions.resources.list',
                    route: '/v1/sessions/{session_id}/resources',
                    query: ['limit', 'page'],
                    attributes: ['anthropic.session.id' => $sessionID],
                ),
            ),
            convert: ManagedAgentsSessionResource::class,
            page: PageCursor::class,
        );
    }

    /**
     * @api
     *
     * Delete Session Resource
     *
     * @param string $resourceID Path param
     * @param array{
     *   sessionID: string,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     *   workspaceID?: string,
     * }|ResourceDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsDeleteSessionResource>
     *
     * @throws APIException
     */
    public function delete(
        string $resourceID,
        array|ResourceDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ResourceDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );
        $sessionID = $parsed['sessionID'];
        unset($parsed['sessionID']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['v1/sessions/%1$s/resources/%2$s', $sessionID, $resourceID],
            headers: Util::array_transform_keys(
                $parsed,
                [
                    'betas' => 'anthropic-beta',
                    'workspaceID' => 'anthropic-workspace-id',
                ],
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'managed-agents-2026-04-01',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.sessions.resources.delete',
                    route: '/v1/sessions/{session_id}/resources/{resource_id}',
                    attributes: [
                        'anthropic.session.id' => $sessionID,
                        'anthropic.session.resource.id' => $resourceID,
                    ],
                ),
            ),
            convert: ManagedAgentsDeleteSessionResource::class,
        );
    }

    /**
     * @api
     *
     * Add Session Resource
     *
     * @param string $sessionID Path param
     * @param array{
     *   fileID: string,
     *   type?: 'file',
     *   mountPath?: string|null,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     *   workspaceID?: string,
     * }|ResourceAddParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsFileResource>
     *
     * @throws APIException
     */
    public function add(
        string $sessionID,
        array|ResourceAddParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ResourceAddParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = [
            'betas' => 'anthropic-beta',
            'workspaceID' => 'anthropic-workspace-id',
        ];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/sessions/%1$s/resources', $sessionID],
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
                        'anthropic-beta' => 'managed-agents-2026-04-01',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.sessions.resources.add',
                    route: '/v1/sessions/{session_id}/resources',
                    attributes: ['anthropic.session.id' => $sessionID],
                    createdId: 'anthropic.session.resource.id',
                ),
            ),
            convert: ManagedAgentsFileResource::class,
        );
    }
}
