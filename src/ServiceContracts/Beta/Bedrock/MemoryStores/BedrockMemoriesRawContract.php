<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Bedrock\MemoryStores;

use Anthropic\Beta\Bedrock\MemoryStores\Memories\BedrockMemoryCreateParams;
use Anthropic\Beta\Bedrock\MemoryStores\Memories\BedrockMemoryDeleteParams;
use Anthropic\Beta\Bedrock\MemoryStores\Memories\BedrockMemoryListParams;
use Anthropic\Beta\Bedrock\MemoryStores\Memories\BedrockMemoryRetrieveParams;
use Anthropic\Beta\Bedrock\MemoryStores\Memories\BedrockMemoryUpdateParams;
use Anthropic\Beta\MemoryStores\Memories\ManagedAgentsDeletedMemory;
use Anthropic\Beta\MemoryStores\Memories\ManagedAgentsMemory;
use Anthropic\Beta\MemoryStores\Memories\ManagedAgentsMemoryPrefix;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface BedrockMemoriesRawContract
{
    /**
     * @api
     *
     * @param string $memoryStoreID Path param: The ID of the memory store to create the memory in (`memstore_...`).
     * @param array<string,mixed>|BedrockMemoryCreateParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $memoryID Path param: The ID of the memory to retrieve (`mem_...`).
     * @param array<string,mixed>|BedrockMemoryRetrieveParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $memoryID Path param: The ID of the memory to update (`mem_...`).
     * @param array<string,mixed>|BedrockMemoryUpdateParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $memoryStoreID Path param: The ID of the memory store to list memories from (`memstore_...`).
     * @param array<string,mixed>|BedrockMemoryListParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $memoryID Path param: The ID of the memory to delete (`mem_...`).
     * @param array<string,mixed>|BedrockMemoryDeleteParams $params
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
    ): BaseResponse;
}
