<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\MemoryStores;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\MemoryStores\Memories\ManagedAgentsDeletedMemory;
use Anthropic\Beta\MemoryStores\Memories\ManagedAgentsMemory;
use Anthropic\Beta\MemoryStores\Memories\ManagedAgentsMemoryListItem;
use Anthropic\Beta\MemoryStores\Memories\ManagedAgentsMemoryPrefix;
use Anthropic\Beta\MemoryStores\Memories\ManagedAgentsMemoryView;
use Anthropic\Beta\MemoryStores\Memories\ManagedAgentsPrecondition;
use Anthropic\Beta\MemoryStores\Memories\MemoryCreateParams;
use Anthropic\Beta\MemoryStores\Memories\MemoryDeleteParams;
use Anthropic\Beta\MemoryStores\Memories\MemoryListParams;
use Anthropic\Beta\MemoryStores\Memories\MemoryRetrieveParams;
use Anthropic\Beta\MemoryStores\Memories\MemoryUpdateParams;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\ApiCallInfo;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\MemoryStores\MemoriesRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 * @phpstan-import-type ManagedAgentsPreconditionShape from \Anthropic\Beta\MemoryStores\Memories\ManagedAgentsPrecondition
 */
final class MemoriesRawService implements MemoriesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Create a Memory
     *
     * @param string $memoryStoreID Path param: The ID of the memory store to create the memory in (`memstore_...`).
     * @param array{
     *   content: string|null,
     *   path: string,
     *   view?: ManagedAgentsMemoryView|value-of<ManagedAgentsMemoryView>,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     *   workspaceID?: string,
     * }|MemoryCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsMemory>
     *
     * @throws APIException
     */
    public function create(
        string $memoryStoreID,
        array|MemoryCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = MemoryCreateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(['view']);
        $header_params = [
            'betas' => 'anthropic-beta',
            'workspaceID' => 'anthropic-workspace-id',
        ];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/memory_stores/%1$s/memories', $memoryStoreID],
            query: array_intersect_key($parsed, $query_params),
            headers: Util::array_transform_keys(
                array_intersect_key(
                    $parsed,
                    array_flip(array_keys($header_params)),
                ),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys([...$query_params, ...$header_params])),
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'agent-memory-2026-07-22',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.memory_stores.memories.create',
                    route: '/v1/memory_stores/{memory_store_id}/memories',
                    query: ['view'],
                    attributes: ['gen_ai.memory.store.id' => $memoryStoreID],
                    createdId: 'gen_ai.memory.record.id',
                ),
            ),
            convert: ManagedAgentsMemory::class,
        );
    }

    /**
     * @api
     *
     * Retrieve a Memory
     *
     * @param string $memoryID Path param: The ID of the memory to retrieve (`mem_...`).
     * @param array{
     *   memoryStoreID: string,
     *   view?: ManagedAgentsMemoryView|value-of<ManagedAgentsMemoryView>,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     *   workspaceID?: string,
     * }|MemoryRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsMemory>
     *
     * @throws APIException
     */
    public function retrieve(
        string $memoryID,
        array|MemoryRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = MemoryRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );
        $memoryStoreID = $parsed['memoryStoreID'];
        unset($parsed['memoryStoreID']);
        $query_params = array_flip(['view']);

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'v1/memory_stores/%1$s/memories/%2$s',
                $memoryStoreID,
                $memoryID,
            ],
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
                        'anthropic-beta' => 'agent-memory-2026-07-22',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.memory_stores.memories.retrieve',
                    route: '/v1/memory_stores/{memory_store_id}/memories/{memory_id}',
                    query: ['view'],
                    attributes: [
                        'gen_ai.memory.store.id' => $memoryStoreID,
                        'gen_ai.memory.record.id' => $memoryID,
                    ],
                ),
            ),
            convert: ManagedAgentsMemory::class,
        );
    }

    /**
     * @api
     *
     * Update a Memory
     *
     * @param string $memoryID Path param: The ID of the memory to update (`mem_...`).
     * @param array{
     *   memoryStoreID: string,
     *   view?: ManagedAgentsMemoryView|value-of<ManagedAgentsMemoryView>,
     *   content?: string|null,
     *   path?: string|null,
     *   precondition?: ManagedAgentsPrecondition|ManagedAgentsPreconditionShape,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     *   workspaceID?: string,
     * }|MemoryUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsMemory>
     *
     * @throws APIException
     */
    public function update(
        string $memoryID,
        array|MemoryUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = MemoryUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $memoryStoreID = $parsed['memoryStoreID'];
        unset($parsed['memoryStoreID']);
        $query_params = array_flip(['view']);
        $header_params = [
            'betas' => 'anthropic-beta',
            'workspaceID' => 'anthropic-workspace-id',
        ];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'v1/memory_stores/%1$s/memories/%2$s',
                $memoryStoreID,
                $memoryID,
            ],
            query: array_intersect_key($parsed, $query_params),
            headers: Util::array_transform_keys(
                array_intersect_key(
                    $parsed,
                    array_flip(array_keys($header_params)),
                ),
                $header_params,
            ),
            body: (object) array_diff_key(
                array_diff_key(
                    $parsed,
                    array_flip(
                        array_keys([...$query_params, ...$header_params])
                    ),
                ),
                array_flip(['memoryStoreID']),
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'agent-memory-2026-07-22',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.memory_stores.memories.update',
                    route: '/v1/memory_stores/{memory_store_id}/memories/{memory_id}',
                    query: ['view'],
                    attributes: [
                        'gen_ai.memory.store.id' => $memoryStoreID,
                        'gen_ai.memory.record.id' => $memoryID,
                    ],
                ),
            ),
            convert: ManagedAgentsMemory::class,
        );
    }

    /**
     * @api
     *
     * List Memories
     *
     * @param string $memoryStoreID Path param: The ID of the memory store to list memories from (`memstore_...`).
     * @param array{
     *   depth?: int,
     *   limit?: int,
     *   page?: string,
     *   pathPrefix?: string,
     *   view?: ManagedAgentsMemoryView|value-of<ManagedAgentsMemoryView>,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     *   workspaceID?: string,
     * }|MemoryListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<ManagedAgentsMemory|ManagedAgentsMemoryPrefix>>
     *
     * @throws APIException
     */
    public function list(
        string $memoryStoreID,
        array|MemoryListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = MemoryListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(
            ['depth', 'limit', 'page', 'pathPrefix', 'view']
        );

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/memory_stores/%1$s/memories', $memoryStoreID],
            query: Util::array_transform_keys(
                array_intersect_key($parsed, $query_params),
                ['pathPrefix' => 'path_prefix'],
            ),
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
                        'anthropic-beta' => 'agent-memory-2026-07-22',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.memory_stores.memories.list',
                    route: '/v1/memory_stores/{memory_store_id}/memories',
                    query: ['depth', 'limit', 'page', 'path_prefix', 'view'],
                    contentQuery: ['page'],
                    attributes: ['gen_ai.memory.store.id' => $memoryStoreID],
                ),
            ),
            convert: ManagedAgentsMemoryListItem::class,
            page: PageCursor::class,
        );
    }

    /**
     * @api
     *
     * Delete a Memory
     *
     * @param string $memoryID Path param: The ID of the memory to delete (`mem_...`).
     * @param array{
     *   memoryStoreID: string,
     *   expectedContentSha256?: string,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     *   workspaceID?: string,
     * }|MemoryDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsDeletedMemory>
     *
     * @throws APIException
     */
    public function delete(
        string $memoryID,
        array|MemoryDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = MemoryDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );
        $memoryStoreID = $parsed['memoryStoreID'];
        unset($parsed['memoryStoreID']);
        $query_params = array_flip(['expectedContentSha256']);

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: [
                'v1/memory_stores/%1$s/memories/%2$s',
                $memoryStoreID,
                $memoryID,
            ],
            query: Util::array_transform_keys(
                array_intersect_key($parsed, $query_params),
                ['expectedContentSha256' => 'expected_content_sha256'],
            ),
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
                        'anthropic-beta' => 'agent-memory-2026-07-22',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.memory_stores.memories.delete',
                    route: '/v1/memory_stores/{memory_store_id}/memories/{memory_id}',
                    query: ['expected_content_sha256'],
                    attributes: [
                        'gen_ai.memory.store.id' => $memoryStoreID,
                        'gen_ai.memory.record.id' => $memoryID,
                    ],
                ),
            ),
            convert: ManagedAgentsDeletedMemory::class,
        );
    }
}
