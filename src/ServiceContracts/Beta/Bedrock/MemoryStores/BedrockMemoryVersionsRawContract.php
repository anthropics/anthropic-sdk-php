<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Bedrock\MemoryStores;

use Anthropic\Beta\Bedrock\MemoryStores\MemoryVersions\BedrockMemoryVersionListParams;
use Anthropic\Beta\Bedrock\MemoryStores\MemoryVersions\BedrockMemoryVersionRedactParams;
use Anthropic\Beta\Bedrock\MemoryStores\MemoryVersions\BedrockMemoryVersionRetrieveParams;
use Anthropic\Beta\Bedrock\MemoryStores\MemoryVersions\BetaManagedAgentsBedrockMemoryVersion;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface BedrockMemoryVersionsRawContract
{
    /**
     * @api
     *
     * @param string $memoryVersionID Path param: The ID of the memory version to retrieve (`memver_...`).
     * @param array<string,mixed>|BedrockMemoryVersionRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaManagedAgentsBedrockMemoryVersion>
     *
     * @throws APIException
     */
    public function retrieve(
        string $memoryVersionID,
        array|BedrockMemoryVersionRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $memoryStoreID Path param: The ID of the memory store whose version history to list (`memstore_...`).
     * @param array<string,mixed>|BedrockMemoryVersionListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<BetaManagedAgentsBedrockMemoryVersion>>
     *
     * @throws APIException
     */
    public function list(
        string $memoryStoreID,
        array|BedrockMemoryVersionListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $memoryVersionID Path param: The ID of the memory version to redact (`memver_...`).
     * @param array<string,mixed>|BedrockMemoryVersionRedactParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaManagedAgentsBedrockMemoryVersion>
     *
     * @throws APIException
     */
    public function redact(
        string $memoryVersionID,
        array|BedrockMemoryVersionRedactParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
