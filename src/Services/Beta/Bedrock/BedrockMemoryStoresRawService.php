<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Bedrock;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\MemoryStores\BedrockMemoryStoreArchiveParams;
use Anthropic\Beta\Bedrock\MemoryStores\BedrockMemoryStoreCreateParams;
use Anthropic\Beta\Bedrock\MemoryStores\BedrockMemoryStoreDeleteParams;
use Anthropic\Beta\Bedrock\MemoryStores\BedrockMemoryStoreListParams;
use Anthropic\Beta\Bedrock\MemoryStores\BedrockMemoryStoreRetrieveParams;
use Anthropic\Beta\Bedrock\MemoryStores\BedrockMemoryStoreUpdateParams;
use Anthropic\Beta\Bedrock\MemoryStores\ManagedAgentsBedrockMemoryStore;
use Anthropic\Beta\Bedrock\MemoryStores\ManagedAgentsBedrockMemoryStoreListItem;
use Anthropic\Beta\Bedrock\MemoryStores\ManagedAgentsManagedMemoryStoreBackend;
use Anthropic\Beta\MemoryStores\BetaManagedAgentsDeletedMemoryStore;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\ApiCallInfo;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Bedrock\BedrockMemoryStoresRawContract;

/**
 * @phpstan-import-type ManagedAgentsManagedMemoryStoreBackendShape from \Anthropic\Beta\Bedrock\MemoryStores\ManagedAgentsManagedMemoryStoreBackend
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class BedrockMemoryStoresRawService implements BedrockMemoryStoresRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Create a Memory Store
     *
     * @param array{
     *   name: string,
     *   backend?: ManagedAgentsManagedMemoryStoreBackend|ManagedAgentsManagedMemoryStoreBackendShape|null,
     *   description?: string,
     *   metadata?: array<string,string>,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|BedrockMemoryStoreCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsBedrockMemoryStore>
     *
     * @throws APIException
     */
    public function create(
        array|BedrockMemoryStoreCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockMemoryStoreCreateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['betas' => 'anthropic-beta'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'v1/memory_stores',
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
            )->withQualifiers(
                ['beta' => 'true', 'bedrock' => 'true']
            )->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.memory_stores.create',
                    route: '/v1/memory_stores',
                    createdId: 'gen_ai.memory.store.id',
                ),
            ),
            convert: ManagedAgentsBedrockMemoryStore::class,
        );
    }

    /**
     * @api
     *
     * Retrieve a Memory Store
     *
     * @param string $memoryStoreID The ID of the memory store to retrieve (`memstore_...`).
     * @param array{
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>
     * }|BedrockMemoryStoreRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsBedrockMemoryStore>
     *
     * @throws APIException
     */
    public function retrieve(
        string $memoryStoreID,
        array|BedrockMemoryStoreRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockMemoryStoreRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/memory_stores/%1$s', $memoryStoreID],
            headers: Util::array_transform_keys(
                $parsed,
                ['betas' => 'anthropic-beta'],
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'managed-agents-2026-04-01',
                    ],
                ],
                $options,
            )->withQualifiers(
                ['beta' => 'true', 'bedrock' => 'true']
            )->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.memory_stores.retrieve',
                    route: '/v1/memory_stores/{memory_store_id}',
                    attributes: ['gen_ai.memory.store.id' => $memoryStoreID],
                ),
            ),
            convert: ManagedAgentsBedrockMemoryStore::class,
        );
    }

    /**
     * @api
     *
     * Update a Memory Store
     *
     * @param string $memoryStoreID Path param: The ID of the memory store to update (`memstore_...`). The request fails with HTTP status 400 if the store is archived.
     * @param array{
     *   description?: string|null,
     *   metadata?: array<string,string|null>|null,
     *   name?: string|null,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|BedrockMemoryStoreUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsBedrockMemoryStore>
     *
     * @throws APIException
     */
    public function update(
        string $memoryStoreID,
        array|BedrockMemoryStoreUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockMemoryStoreUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['betas' => 'anthropic-beta'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/memory_stores/%1$s', $memoryStoreID],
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
            )->withQualifiers(
                ['beta' => 'true', 'bedrock' => 'true']
            )->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.memory_stores.update',
                    route: '/v1/memory_stores/{memory_store_id}',
                    attributes: ['gen_ai.memory.store.id' => $memoryStoreID],
                ),
            ),
            convert: ManagedAgentsBedrockMemoryStore::class,
        );
    }

    /**
     * @api
     *
     * List Memory Stores
     *
     * @param array{
     *   createdAtGte?: \DateTimeInterface,
     *   createdAtLte?: \DateTimeInterface,
     *   createdByMe?: bool,
     *   includeArchived?: bool,
     *   limit?: int,
     *   page?: string,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|BedrockMemoryStoreListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<ManagedAgentsBedrockMemoryStoreListItem>>
     *
     * @throws APIException
     */
    public function list(
        array|BedrockMemoryStoreListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockMemoryStoreListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(
            [
                'createdAtGte',
                'createdAtLte',
                'createdByMe',
                'includeArchived',
                'limit',
                'page',
            ],
        );

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/memory_stores',
            query: Util::array_transform_keys(
                array_intersect_key($parsed, $query_params),
                [
                    'createdAtGte' => 'created_at[gte]',
                    'createdAtLte' => 'created_at[lte]',
                    'createdByMe' => 'created_by_me',
                    'includeArchived' => 'include_archived',
                ],
            ),
            headers: Util::array_transform_keys(
                $header_params,
                ['betas' => 'anthropic-beta'],
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'managed-agents-2026-04-01',
                    ],
                ],
                $options,
            )->withQualifiers(
                ['beta' => 'true', 'bedrock' => 'true']
            )->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.memory_stores.list',
                    route: '/v1/memory_stores',
                    query: [
                        'created_at[gte]',
                        'created_at[lte]',
                        'created_by_me',
                        'include_archived',
                        'limit',
                        'page',
                    ],
                ),
            ),
            convert: ManagedAgentsBedrockMemoryStoreListItem::class,
            page: PageCursor::class,
        );
    }

    /**
     * @api
     *
     * Delete a Memory Store
     *
     * @param string $memoryStoreID The ID of the memory store to delete (`memstore_...`). Deleting a store can't be undone, and no other store can take its ID.
     * @param array{
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>
     * }|BedrockMemoryStoreDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaManagedAgentsDeletedMemoryStore>
     *
     * @throws APIException
     */
    public function delete(
        string $memoryStoreID,
        array|BedrockMemoryStoreDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockMemoryStoreDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['v1/memory_stores/%1$s', $memoryStoreID],
            headers: Util::array_transform_keys(
                $parsed,
                ['betas' => 'anthropic-beta'],
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'managed-agents-2026-04-01',
                    ],
                ],
                $options,
            )->withQualifiers(
                ['beta' => 'true', 'bedrock' => 'true']
            )->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.memory_stores.delete',
                    route: '/v1/memory_stores/{memory_store_id}',
                    attributes: ['gen_ai.memory.store.id' => $memoryStoreID],
                ),
            ),
            convert: BetaManagedAgentsDeletedMemoryStore::class,
        );
    }

    /**
     * @api
     *
     * Archive a Memory Store
     *
     * @param string $memoryStoreID The ID of the memory store to archive (`memstore_...`). Archiving can't be undone. Archiving a store that is already archived returns it unchanged.
     * @param array{
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>
     * }|BedrockMemoryStoreArchiveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsBedrockMemoryStore>
     *
     * @throws APIException
     */
    public function archive(
        string $memoryStoreID,
        array|BedrockMemoryStoreArchiveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockMemoryStoreArchiveParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/memory_stores/%1$s/archive', $memoryStoreID],
            headers: Util::array_transform_keys(
                $parsed,
                ['betas' => 'anthropic-beta'],
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'managed-agents-2026-04-01',
                    ],
                ],
                $options,
            )->withQualifiers(
                ['beta' => 'true', 'bedrock' => 'true']
            )->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.memory_stores.archive',
                    route: '/v1/memory_stores/{memory_store_id}/archive',
                    attributes: ['gen_ai.memory.store.id' => $memoryStoreID],
                ),
            ),
            convert: ManagedAgentsBedrockMemoryStore::class,
        );
    }
}
