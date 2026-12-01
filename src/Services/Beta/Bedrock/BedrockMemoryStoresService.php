<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Bedrock;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\MemoryStores\ManagedAgentsBedrockMemoryStore;
use Anthropic\Beta\Bedrock\MemoryStores\ManagedAgentsBedrockMemoryStoreListItem;
use Anthropic\Beta\Bedrock\MemoryStores\ManagedAgentsManagedMemoryStoreBackend;
use Anthropic\Beta\MemoryStores\BetaManagedAgentsDeletedMemoryStore;
use Anthropic\Client;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Bedrock\BedrockMemoryStoresContract;
use Anthropic\Services\Beta\Bedrock\MemoryStores\BedrockMemoriesService;
use Anthropic\Services\Beta\Bedrock\MemoryStores\BedrockMemoryVersionsService;

/**
 * @phpstan-import-type ManagedAgentsManagedMemoryStoreBackendShape from \Anthropic\Beta\Bedrock\MemoryStores\ManagedAgentsManagedMemoryStoreBackend
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class BedrockMemoryStoresService implements BedrockMemoryStoresContract
{
    /**
     * @api
     */
    public BedrockMemoryStoresRawService $raw;

    /**
     * @api
     */
    public BedrockMemoriesService $memories;

    /**
     * @api
     */
    public BedrockMemoryVersionsService $memoryVersions;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new BedrockMemoryStoresRawService($client);
        $this->memories = new BedrockMemoriesService($client);
        $this->memoryVersions = new BedrockMemoryVersionsService($client);
    }

    /**
     * @api
     *
     * Create a Memory Store
     *
     * @param string $name Body param: The name of the memory store, 1 to 255 characters long, without control characters. Names don't have to be unique. Shown to the agent in sessions that attach the store.
     * @param ManagedAgentsManagedMemoryStoreBackend|ManagedAgentsManagedMemoryStoreBackendShape|null $backend Body param: Where the store's memories are kept. Omitted and null mean `{"type": "managed"}`. Can't be changed after create.
     * @param string $description Body param: Free-text description of what the store contains, up to 1,024 characters. Shown to the agent in sessions that attach the store, so word it to be useful to the agent.
     * @param array<string,string> $metadata Body param: Key-value pairs for your own use. At most 16 pairs, keys up to 64 characters, values up to 512 characters.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $name,
        ManagedAgentsManagedMemoryStoreBackend|array|null $backend = null,
        ?string $description = null,
        ?array $metadata = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): ManagedAgentsBedrockMemoryStore {
        $params = Util::removeNulls(
            [
                'name' => $name,
                'backend' => $backend,
                'description' => $description,
                'metadata' => $metadata,
                'betas' => $betas,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Retrieve a Memory Store
     *
     * @param string $memoryStoreID The ID of the memory store to retrieve (`memstore_...`).
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $memoryStoreID,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): ManagedAgentsBedrockMemoryStore {
        $params = Util::removeNulls(['betas' => $betas]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($memoryStoreID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Update a Memory Store
     *
     * @param string $memoryStoreID Path param: The ID of the memory store to update (`memstore_...`). The request fails with HTTP status 400 if the store is archived.
     * @param string|null $description Body param: New description for the store, up to 1,024 characters. Pass an empty string to clear it.
     * @param array<string,string|null>|null $metadata Body param: Changes to apply to the memory store's metadata. Keys you leave out keep their values.
     *
     * Set a key to a string to add or replace it, or to `null` to remove it. After the change, the metadata can hold at most 16 key-value pairs. Keys are 1 to 64 characters long and values at most 512 characters.
     * @param string|null $name Body param: The new name of the memory store, 1 to 255 characters long, without control characters.
     *
     * Sessions created after the change use the new name for the store's directory under `/mnt/memory/`.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $memoryStoreID,
        ?string $description = null,
        ?array $metadata = null,
        ?string $name = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): ManagedAgentsBedrockMemoryStore {
        $params = Util::removeNulls(
            [
                'description' => $description,
                'metadata' => $metadata,
                'name' => $name,
                'betas' => $betas,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($memoryStoreID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List Memory Stores
     *
     * @param \DateTimeInterface $createdAtGte Query param: Return only memory stores created at or after this time (inclusive).
     * @param \DateTimeInterface $createdAtLte Query param: Return only memory stores created at or before this time.
     * @param bool $createdByMe Query param: When true, returns only memory stores that the caller created. Default: false.
     * @param bool $includeArchived Query param: Include archived stores in results. Defaults to false.
     * @param int $limit Query param: Maximum number of stores to return per page. Default 20, maximum 100.
     * @param string $page Query param: Opaque pagination cursor from a previous response. It doesn't carry filters: resend them with every request.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @return PageCursor<ManagedAgentsBedrockMemoryStoreListItem>
     *
     * @throws APIException
     */
    public function list(
        ?\DateTimeInterface $createdAtGte = null,
        ?\DateTimeInterface $createdAtLte = null,
        ?bool $createdByMe = null,
        ?bool $includeArchived = null,
        ?int $limit = null,
        ?string $page = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): PageCursor {
        $params = Util::removeNulls(
            [
                'createdAtGte' => $createdAtGte,
                'createdAtLte' => $createdAtLte,
                'createdByMe' => $createdByMe,
                'includeArchived' => $includeArchived,
                'limit' => $limit,
                'page' => $page,
                'betas' => $betas,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Delete a Memory Store
     *
     * @param string $memoryStoreID The ID of the memory store to delete (`memstore_...`). Deleting a store can't be undone, and no other store can take its ID.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $memoryStoreID,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): BetaManagedAgentsDeletedMemoryStore {
        $params = Util::removeNulls(['betas' => $betas]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($memoryStoreID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Archive a Memory Store
     *
     * @param string $memoryStoreID The ID of the memory store to archive (`memstore_...`). Archiving can't be undone. Archiving a store that is already archived returns it unchanged.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function archive(
        string $memoryStoreID,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): ManagedAgentsBedrockMemoryStore {
        $params = Util::removeNulls(['betas' => $betas]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->archive($memoryStoreID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
