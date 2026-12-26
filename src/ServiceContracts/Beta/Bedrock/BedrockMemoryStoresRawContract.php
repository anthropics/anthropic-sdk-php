<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Bedrock;

use Anthropic\Beta\Bedrock\MemoryStores\BedrockMemoryStoreArchiveParams;
use Anthropic\Beta\Bedrock\MemoryStores\BedrockMemoryStoreCreateParams;
use Anthropic\Beta\Bedrock\MemoryStores\BedrockMemoryStoreDeleteParams;
use Anthropic\Beta\Bedrock\MemoryStores\BedrockMemoryStoreListParams;
use Anthropic\Beta\Bedrock\MemoryStores\BedrockMemoryStoreRetrieveParams;
use Anthropic\Beta\Bedrock\MemoryStores\BedrockMemoryStoreUpdateParams;
use Anthropic\Beta\Bedrock\MemoryStores\ManagedAgentsBedrockMemoryStore;
use Anthropic\Beta\Bedrock\MemoryStores\ManagedAgentsBedrockMemoryStoreListItem;
use Anthropic\Beta\MemoryStores\BetaManagedAgentsDeletedMemoryStore;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface BedrockMemoryStoresRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|BedrockMemoryStoreCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsBedrockMemoryStore>
     *
     * @throws APIException
     */
    public function create(
        array|BedrockMemoryStoreCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $memoryStoreID The ID of the memory store to retrieve (`memstore_...`).
     * @param array<string,mixed>|BedrockMemoryStoreRetrieveParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $memoryStoreID Path param: The ID of the memory store to update (`memstore_...`). The request fails with HTTP status 400 if the store is archived.
     * @param array<string,mixed>|BedrockMemoryStoreUpdateParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|BedrockMemoryStoreListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<ManagedAgentsBedrockMemoryStoreListItem>>
     *
     * @throws APIException
     */
    public function list(
        array|BedrockMemoryStoreListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $memoryStoreID The ID of the memory store to delete (`memstore_...`). Deleting a store can't be undone, and no other store can take its ID.
     * @param array<string,mixed>|BedrockMemoryStoreDeleteParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $memoryStoreID The ID of the memory store to archive (`memstore_...`). Archiving can't be undone. Archiving a store that is already archived returns it unchanged.
     * @param array<string,mixed>|BedrockMemoryStoreArchiveParams $params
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
    ): BaseResponse;
}
