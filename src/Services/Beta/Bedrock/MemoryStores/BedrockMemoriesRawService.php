<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Bedrock\MemoryStores;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\MemoryStores\Memories\BedrockMemoryCreateParams;
use Anthropic\Beta\Bedrock\MemoryStores\Memories\BedrockMemoryDeleteParams;
use Anthropic\Beta\Bedrock\MemoryStores\Memories\BedrockMemoryListParams;
use Anthropic\Beta\Bedrock\MemoryStores\Memories\BedrockMemoryRetrieveParams;
use Anthropic\Beta\Bedrock\MemoryStores\Memories\BedrockMemoryUpdateParams;
use Anthropic\Beta\MemoryStores\Memories\ManagedAgentsDeletedMemory;
use Anthropic\Beta\MemoryStores\Memories\ManagedAgentsMemory;
use Anthropic\Beta\MemoryStores\Memories\ManagedAgentsMemoryListItem;
use Anthropic\Beta\MemoryStores\Memories\ManagedAgentsMemoryPrefix;
use Anthropic\Beta\MemoryStores\Memories\ManagedAgentsMemoryView;
use Anthropic\Beta\MemoryStores\Memories\ManagedAgentsPrecondition;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\ApiCallInfo;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Bedrock\MemoryStores\BedrockMemoriesRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 * @phpstan-import-type ManagedAgentsPreconditionShape from \Anthropic\Beta\MemoryStores\Memories\ManagedAgentsPrecondition
 */
final class BedrockMemoriesRawService implements BedrockMemoriesRawContract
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
     * }|BedrockMemoryCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsMemory>
     *
     * @throws APIException
     */
    public function create(
        string $memoryStoreID,
        array|BedrockMemoryCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockMemoryCreateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(['view']);
        $header_params = ['betas' => 'anthropic-beta'];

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
                        'anthropic-beta' => 'managed-agents-2026-04-01',
                    ],
                ],
                $options,
            )->withQualifiers(
                ['beta' => 'true', 'bedrock' => 'true']
            )->withApiCall(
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
     * }|BedrockMemoryRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsMemory>
     *
     * @throws APIException
     */
    public function retrieve(
        string $memoryID,
        array|BedrockMemoryRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockMemoryRetrieveParams::parseRequest(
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
     * }|BedrockMemoryUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsMemory>
     *
     * @throws APIException
     */
    public function update(
        string $memoryID,
        array|BedrockMemoryUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockMemoryUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $memoryStoreID = $parsed['memoryStoreID'];
        unset($parsed['memoryStoreID']);
        $query_params = array_flip(['view']);
        $header_params = ['betas' => 'anthropic-beta'];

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
                        'anthropic-beta' => 'managed-agents-2026-04-01',
                    ],
                ],
                $options,
            )->withQualifiers(
                ['beta' => 'true', 'bedrock' => 'true']
            )->withApiCall(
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
     * }|BedrockMemoryListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<ManagedAgentsMemory|ManagedAgentsMemoryPrefix>>
     *
     * @throws APIException
     */
    public function list(
        string $memoryStoreID,
        array|BedrockMemoryListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockMemoryListParams::parseRequest(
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
     * }|BedrockMemoryDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsDeletedMemory>
     *
     * @throws APIException
     */
    public function delete(
        string $memoryID,
        array|BedrockMemoryDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockMemoryDeleteParams::parseRequest(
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
