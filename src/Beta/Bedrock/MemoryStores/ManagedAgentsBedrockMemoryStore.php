<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\MemoryStores;

use Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsIAMUserActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsPersonActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsRoleActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsRootUserActor;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A `memory_store` on Amazon Bedrock: a named container for agent memories. Attach a store to a session via `resources[]`.
 *
 * @phpstan-import-type ManagedAgentsManagedMemoryStoreBackendShape from \Anthropic\Beta\Bedrock\MemoryStores\ManagedAgentsManagedMemoryStoreBackend
 * @phpstan-import-type ManagedAgentsCallerIdentityShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity
 * @phpstan-import-type ManagedAgentsCallerIdentityVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity
 *
 * @phpstan-type ManagedAgentsBedrockMemoryStoreShape = array{
 *   id: string,
 *   archivedAt: \DateTimeInterface|null,
 *   backend: ManagedAgentsManagedMemoryStoreBackend|ManagedAgentsManagedMemoryStoreBackendShape,
 *   createdAt: \DateTimeInterface,
 *   createdBy: ManagedAgentsCallerIdentityShape|null,
 *   description: string,
 *   metadata: array<string,string>,
 *   name: string,
 *   resourceARN: string|null,
 *   type: 'memory_store',
 *   updatedAt: \DateTimeInterface,
 * }
 */
final class ManagedAgentsBedrockMemoryStore implements BaseModel
{
    /** @use SdkModel<ManagedAgentsBedrockMemoryStoreShape> */
    use SdkModel;

    /** @var 'memory_store' $type */
    #[Required(type: new ConstantOf('memory_store'))]
    public string $type = 'memory_store';

    /**
     * The unique ID of the memory store (`memstore_...`). Use it to attach the store to a session.
     */
    #[Required]
    public string $id;

    /**
     * When the memory store was archived. Null if it hasn't been.
     */
    #[Required('archived_at')]
    public ?\DateTimeInterface $archivedAt;

    /**
     * Where the store's memories are kept. It never changes.
     */
    #[Required]
    public ManagedAgentsManagedMemoryStoreBackend $backend;

    /**
     * When the memory store was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * The caller that created the memory store. Null when no creator was recorded.
     *
     * @var ManagedAgentsCallerIdentityVariants|null $createdBy
     */
    #[Required('created_by', union: ManagedAgentsCallerIdentity::class)]
    public ManagedAgentsPersonActor|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $createdBy;

    /**
     * Free-text description of what the store contains. Empty string when unset.
     */
    #[Required]
    public string $description;

    /**
     * Key-value pairs for your own use.
     *
     * @var array<string,string> $metadata
     */
    #[Required(map: 'string')]
    public array $metadata;

    /**
     * Human-readable name for the store.
     */
    #[Required]
    public string $name;

    /**
     * ARN of the memory store itself, not of an IAM role. It never changes. Null for a store that was created without one.
     */
    #[Required('resource_arn')]
    public ?string $resourceARN;

    /**
     * When the memory store was last changed. Archiving the store sets it too, the first time only.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * `new ManagedAgentsBedrockMemoryStore()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsBedrockMemoryStore::with(
     *   id: ...,
     *   archivedAt: ...,
     *   backend: ...,
     *   createdAt: ...,
     *   createdBy: ...,
     *   description: ...,
     *   metadata: ...,
     *   name: ...,
     *   resourceARN: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsBedrockMemoryStore())
     *   ->withID(...)
     *   ->withArchivedAt(...)
     *   ->withBackend(...)
     *   ->withCreatedAt(...)
     *   ->withCreatedBy(...)
     *   ->withDescription(...)
     *   ->withMetadata(...)
     *   ->withName(...)
     *   ->withResourceARN(...)
     *   ->withUpdatedAt(...)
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
     * @param ManagedAgentsManagedMemoryStoreBackend|ManagedAgentsManagedMemoryStoreBackendShape $backend
     * @param ManagedAgentsCallerIdentityShape|null $createdBy
     * @param array<string,string> $metadata
     */
    public static function with(
        string $id,
        ?\DateTimeInterface $archivedAt,
        ManagedAgentsManagedMemoryStoreBackend|array $backend,
        \DateTimeInterface $createdAt,
        ManagedAgentsPersonActor|array|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $createdBy,
        string $description,
        array $metadata,
        string $name,
        ?string $resourceARN,
        \DateTimeInterface $updatedAt,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['archivedAt'] = $archivedAt;
        $self['backend'] = $backend;
        $self['createdAt'] = $createdAt;
        $self['createdBy'] = $createdBy;
        $self['description'] = $description;
        $self['metadata'] = $metadata;
        $self['name'] = $name;
        $self['resourceARN'] = $resourceARN;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * The unique ID of the memory store (`memstore_...`). Use it to attach the store to a session.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * When the memory store was archived. Null if it hasn't been.
     */
    public function withArchivedAt(?\DateTimeInterface $archivedAt): self
    {
        $self = clone $this;
        $self['archivedAt'] = $archivedAt;

        return $self;
    }

    /**
     * Where the store's memories are kept. It never changes.
     *
     * @param ManagedAgentsManagedMemoryStoreBackend|ManagedAgentsManagedMemoryStoreBackendShape $backend
     */
    public function withBackend(
        ManagedAgentsManagedMemoryStoreBackend|array $backend
    ): self {
        $self = clone $this;
        $self['backend'] = $backend;

        return $self;
    }

    /**
     * When the memory store was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * The caller that created the memory store. Null when no creator was recorded.
     *
     * @param ManagedAgentsCallerIdentityShape|null $createdBy
     */
    public function withCreatedBy(
        ManagedAgentsPersonActor|array|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $createdBy,
    ): self {
        $self = clone $this;
        $self['createdBy'] = $createdBy;

        return $self;
    }

    /**
     * Free-text description of what the store contains. Empty string when unset.
     */
    public function withDescription(string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * Key-value pairs for your own use.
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
     * Human-readable name for the store.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * ARN of the memory store itself, not of an IAM role. It never changes. Null for a store that was created without one.
     */
    public function withResourceARN(?string $resourceARN): self
    {
        $self = clone $this;
        $self['resourceARN'] = $resourceARN;

        return $self;
    }

    /**
     * @param 'memory_store' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * When the memory store was last changed. Archiving the store sets it too, the first time only.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
