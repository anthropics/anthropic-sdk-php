<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Bedrock\MemoryStores;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\MemoryStores\MemoryVersions\BedrockMemoryVersionListParams;
use Anthropic\Beta\Bedrock\MemoryStores\MemoryVersions\BedrockMemoryVersionRedactParams;
use Anthropic\Beta\Bedrock\MemoryStores\MemoryVersions\BedrockMemoryVersionRetrieveParams;
use Anthropic\Beta\Bedrock\MemoryStores\MemoryVersions\BetaManagedAgentsBedrockMemoryVersion;
use Anthropic\Beta\MemoryStores\Memories\ManagedAgentsMemoryView;
use Anthropic\Beta\MemoryStores\MemoryVersions\ManagedAgentsMemoryVersionOperation;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\ApiCallInfo;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Bedrock\MemoryStores\BedrockMemoryVersionsRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class BedrockMemoryVersionsRawService implements BedrockMemoryVersionsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Retrieve a Memory Version
     *
     * @param string $memoryVersionID Path param: The ID of the memory version to retrieve (`memver_...`).
     * @param array{
     *   memoryStoreID: string,
     *   view?: ManagedAgentsMemoryView|value-of<ManagedAgentsMemoryView>,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|BedrockMemoryVersionRetrieveParams $params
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
    ): BaseResponse {
        [$parsed, $options] = BedrockMemoryVersionRetrieveParams::parseRequest(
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
                'v1/memory_stores/%1$s/memory_versions/%2$s',
                $memoryStoreID,
                $memoryVersionID,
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
                    name: 'anthropic.memory_stores.memory_versions.retrieve',
                    route: '/v1/memory_stores/{memory_store_id}/memory_versions/{memory_version_id}',
                    query: ['view'],
                    attributes: [
                        'gen_ai.memory.store.id' => $memoryStoreID,
                        'anthropic.memory_store.memory_version.id' => $memoryVersionID,
                    ],
                ),
            ),
            convert: BetaManagedAgentsBedrockMemoryVersion::class,
        );
    }

    /**
     * @api
     *
     * List Memory Versions
     *
     * @param string $memoryStoreID Path param: The ID of the memory store whose version history to list (`memstore_...`).
     * @param array{
     *   createdAtGte?: \DateTimeInterface,
     *   createdAtLte?: \DateTimeInterface,
     *   createdByMe?: bool,
     *   limit?: int,
     *   memoryID?: string,
     *   operation?: ManagedAgentsMemoryVersionOperation|value-of<ManagedAgentsMemoryVersionOperation>,
     *   page?: string,
     *   sessionID?: string,
     *   sessionThreadID?: string,
     *   toolUseID?: string,
     *   view?: ManagedAgentsMemoryView|value-of<ManagedAgentsMemoryView>,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|BedrockMemoryVersionListParams $params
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
    ): BaseResponse {
        [$parsed, $options] = BedrockMemoryVersionListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(
            [
                'createdAtGte',
                'createdAtLte',
                'createdByMe',
                'limit',
                'memoryID',
                'operation',
                'page',
                'sessionID',
                'sessionThreadID',
                'toolUseID',
                'view',
            ],
        );

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/memory_stores/%1$s/memory_versions', $memoryStoreID],
            query: Util::array_transform_keys(
                array_intersect_key($parsed, $query_params),
                [
                    'createdAtGte' => 'created_at[gte]',
                    'createdAtLte' => 'created_at[lte]',
                    'createdByMe' => 'created_by_me',
                    'memoryID' => 'memory_id',
                    'sessionID' => 'session_id',
                    'sessionThreadID' => 'session_thread_id',
                    'toolUseID' => 'tool_use_id',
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
                    name: 'anthropic.memory_stores.memory_versions.list',
                    route: '/v1/memory_stores/{memory_store_id}/memory_versions',
                    query: [
                        'created_at[gte]',
                        'created_at[lte]',
                        'created_by_me',
                        'limit',
                        'memory_id',
                        'operation',
                        'page',
                        'session_id',
                        'session_thread_id',
                        'tool_use_id',
                        'view',
                    ],
                    attributes: ['gen_ai.memory.store.id' => $memoryStoreID],
                ),
            ),
            convert: BetaManagedAgentsBedrockMemoryVersion::class,
            page: PageCursor::class,
        );
    }

    /**
     * @api
     *
     * Redact a Memory Version
     *
     * @param string $memoryVersionID Path param: The ID of the memory version to redact (`memver_...`).
     * @param array{
     *   memoryStoreID: string,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|BedrockMemoryVersionRedactParams $params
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
    ): BaseResponse {
        [$parsed, $options] = BedrockMemoryVersionRedactParams::parseRequest(
            $params,
            $requestOptions,
        );
        $memoryStoreID = $parsed['memoryStoreID'];
        unset($parsed['memoryStoreID']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'v1/memory_stores/%1$s/memory_versions/%2$s/redact',
                $memoryStoreID,
                $memoryVersionID,
            ],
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
                    name: 'anthropic.memory_stores.memory_versions.redact',
                    route: '/v1/memory_stores/{memory_store_id}/memory_versions/{memory_version_id}/redact',
                    attributes: [
                        'gen_ai.memory.store.id' => $memoryStoreID,
                        'anthropic.memory_store.memory_version.id' => $memoryVersionID,
                    ],
                ),
            ),
            convert: BetaManagedAgentsBedrockMemoryVersion::class,
        );
    }
}
