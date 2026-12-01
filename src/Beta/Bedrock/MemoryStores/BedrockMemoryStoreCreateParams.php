<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\MemoryStores;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Create a Memory Store
 *
 * @see Anthropic\Services\Beta\Bedrock\BedrockMemoryStoresService::create()
 *
 * @phpstan-import-type ManagedAgentsManagedMemoryStoreBackendShape from \Anthropic\Beta\Bedrock\MemoryStores\ManagedAgentsManagedMemoryStoreBackend
 *
 * @phpstan-type BedrockMemoryStoreCreateParamsShape = array{
 *   name: string,
 *   backend?: null|ManagedAgentsManagedMemoryStoreBackend|ManagedAgentsManagedMemoryStoreBackendShape,
 *   description?: string|null,
 *   metadata?: array<string,string>|null,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class BedrockMemoryStoreCreateParams implements BaseModel
{
    /** @use SdkModel<BedrockMemoryStoreCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The name of the memory store, 1 to 255 characters long, without control characters. Names don't have to be unique. Shown to the agent in sessions that attach the store.
     */
    #[Required]
    public string $name;

    /**
     * Where the store's memories are kept. Omitted and null mean `{"type": "managed"}`. Can't be changed after create.
     */
    #[Optional(nullable: true)]
    public ?ManagedAgentsManagedMemoryStoreBackend $backend;

    /**
     * Free-text description of what the store contains, up to 1,024 characters. Shown to the agent in sessions that attach the store, so word it to be useful to the agent.
     */
    #[Optional]
    public ?string $description;

    /**
     * Key-value pairs for your own use. At most 16 pairs, keys up to 64 characters, values up to 512 characters.
     *
     * @var array<string,string>|null $metadata
     */
    #[Optional(map: 'string')]
    public ?array $metadata;

    /**
     * This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     *
     * @var list<string|value-of<AnthropicBeta>>|null $betas
     */
    #[Optional(list: AnthropicBeta::class)]
    public ?array $betas;

    /**
     * `new BedrockMemoryStoreCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BedrockMemoryStoreCreateParams::with(name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BedrockMemoryStoreCreateParams())->withName(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param ManagedAgentsManagedMemoryStoreBackend|ManagedAgentsManagedMemoryStoreBackendShape|null $backend
     * @param array<string,string>|null $metadata
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(
        string $name,
        ManagedAgentsManagedMemoryStoreBackend|array|null $backend = null,
        ?string $description = null,
        ?array $metadata = null,
        ?array $betas = null,
    ): self {
        $self = new self;

        $self['name'] = $name;

        null !== $backend && $self['backend'] = $backend;
        null !== $description && $self['description'] = $description;
        null !== $metadata && $self['metadata'] = $metadata;
        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * The name of the memory store, 1 to 255 characters long, without control characters. Names don't have to be unique. Shown to the agent in sessions that attach the store.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Where the store's memories are kept. Omitted and null mean `{"type": "managed"}`. Can't be changed after create.
     *
     * @param ManagedAgentsManagedMemoryStoreBackend|ManagedAgentsManagedMemoryStoreBackendShape|null $backend
     */
    public function withBackend(
        ManagedAgentsManagedMemoryStoreBackend|array|null $backend
    ): self {
        $self = clone $this;
        $self['backend'] = $backend;

        return $self;
    }

    /**
     * Free-text description of what the store contains, up to 1,024 characters. Shown to the agent in sessions that attach the store, so word it to be useful to the agent.
     */
    public function withDescription(string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * Key-value pairs for your own use. At most 16 pairs, keys up to 64 characters, values up to 512 characters.
     *
     * @param array<string,string> $metadata
     */
    public function withMetadata(array $metadata): self
    {
        $self = clone $this;
        $self['metadata'] = $metadata;

        return $self;
    }

    /**
     * This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     *
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas
     */
    public function withBetas(array $betas): self
    {
        $self = clone $this;
        $self['betas'] = $betas;

        return $self;
    }
}
