<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Bedrock\MemoryStores;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\MemoryStores\MemoryVersions\BetaManagedAgentsBedrockMemoryVersion;
use Anthropic\Beta\MemoryStores\Memories\ManagedAgentsMemoryView;
use Anthropic\Beta\MemoryStores\MemoryVersions\ManagedAgentsMemoryVersionOperation;
use Anthropic\Client;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Bedrock\MemoryStores\BedrockMemoryVersionsContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class BedrockMemoryVersionsService implements BedrockMemoryVersionsContract
{
    /**
     * @api
     */
    public BedrockMemoryVersionsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new BedrockMemoryVersionsRawService($client);
    }

    /**
     * @api
     *
     * Retrieve a Memory Version
     *
     * @param string $memoryVersionID Path param: The ID of the memory version to retrieve (`memver_...`).
     * @param string $memoryStoreID Path param: The ID of the memory store that holds the version (`memstore_...`).
     * @param ManagedAgentsMemoryView|value-of<ManagedAgentsMemoryView> $view Query param: Whether a `memory` or `memory_version` in the response includes its `content`. Defaults to `full` on retrieve operations and to `basic` on list, create, and update operations.
     *
     * With `full`, list operations return at most 20 items per page.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $memoryVersionID,
        string $memoryStoreID,
        ManagedAgentsMemoryView|string|null $view = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): BetaManagedAgentsBedrockMemoryVersion {
        $params = Util::removeNulls(
            [
                'memoryStoreID' => $memoryStoreID,
                'view' => $view,
                'betas' => $betas,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($memoryVersionID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List Memory Versions
     *
     * @param string $memoryStoreID Path param: The ID of the memory store whose version history to list (`memstore_...`).
     * @param \DateTimeInterface $createdAtGte Query param: Return versions created at or after this time (inclusive).
     * @param \DateTimeInterface $createdAtLte Query param: Return versions created at or before this time (inclusive).
     * @param bool $createdByMe Query param: When true, returns only versions that the caller wrote through the API. Default: false.
     * @param int $limit Query param: The maximum number of versions to return per page, from 1 to 100. Defaults to 20. With `view=full`, a page holds at most 20 versions.
     * @param string $memoryID Query param: Return only versions of the memory with this ID (`mem_...`). The filter follows renames and still works after the memory is deleted.
     * @param ManagedAgentsMemoryVersionOperation|value-of<ManagedAgentsMemoryVersionOperation> $operation Query param: Return only versions that record this kind of change.
     * @param string $page Query param: Opaque pagination cursor from a previous response.
     * @param string $sessionID Query param: Return only versions that an agent of the session with this ID wrote.
     * @param string $sessionThreadID Query param: Return only versions that the agent of the thread with this ID wrote.
     * @param string $toolUseID Query param: Return only the version that the tool call with this `agent.tool_use` event ID appended, if it appended one.
     * @param ManagedAgentsMemoryView|value-of<ManagedAgentsMemoryView> $view Query param: Whether a `memory` or `memory_version` in the response includes its `content`. Defaults to `full` on retrieve operations and to `basic` on list, create, and update operations.
     *
     * With `full`, list operations return at most 20 items per page.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @return PageCursor<BetaManagedAgentsBedrockMemoryVersion>
     *
     * @throws APIException
     */
    public function list(
        string $memoryStoreID,
        ?\DateTimeInterface $createdAtGte = null,
        ?\DateTimeInterface $createdAtLte = null,
        ?bool $createdByMe = null,
        ?int $limit = null,
        ?string $memoryID = null,
        ManagedAgentsMemoryVersionOperation|string|null $operation = null,
        ?string $page = null,
        ?string $sessionID = null,
        ?string $sessionThreadID = null,
        ?string $toolUseID = null,
        ManagedAgentsMemoryView|string|null $view = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): PageCursor {
        $params = Util::removeNulls(
            [
                'createdAtGte' => $createdAtGte,
                'createdAtLte' => $createdAtLte,
                'createdByMe' => $createdByMe,
                'limit' => $limit,
                'memoryID' => $memoryID,
                'operation' => $operation,
                'page' => $page,
                'sessionID' => $sessionID,
                'sessionThreadID' => $sessionThreadID,
                'toolUseID' => $toolUseID,
                'view' => $view,
                'betas' => $betas,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list($memoryStoreID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Redact a Memory Version
     *
     * @param string $memoryVersionID Path param: The ID of the memory version to redact (`memver_...`).
     * @param string $memoryStoreID Path param: The ID of the memory store that holds the version (`memstore_...`).
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function redact(
        string $memoryVersionID,
        string $memoryStoreID,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): BetaManagedAgentsBedrockMemoryVersion {
        $params = Util::removeNulls(
            ['memoryStoreID' => $memoryStoreID, 'betas' => $betas]
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->redact($memoryVersionID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
