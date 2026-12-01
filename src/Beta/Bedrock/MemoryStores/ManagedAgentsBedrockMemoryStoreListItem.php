<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\MemoryStores;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A `memory_store` on Amazon Bedrock, as the list of memory stores returns it. This item has only these fields. To read the other fields, such as `description`, `metadata` and `backend`, retrieve the store by its `id`.
 *
 * @phpstan-type ManagedAgentsBedrockMemoryStoreListItemShape = array{
 *   id: string,
 *   archivedAt: \DateTimeInterface|null,
 *   createdAt: \DateTimeInterface,
 *   createdByMe: bool,
 *   name: string,
 *   resourceARN: string|null,
 *   type: 'memory_store',
 *   updatedAt: \DateTimeInterface,
 * }
 */
final class ManagedAgentsBedrockMemoryStoreListItem implements BaseModel
{
    /** @use SdkModel<ManagedAgentsBedrockMemoryStoreListItemShape> */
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
     * When the memory store was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * True when the caller that made this list request created the memory store. Otherwise false.
     */
    #[Required('created_by_me')]
    public bool $createdByMe;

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
     * `new ManagedAgentsBedrockMemoryStoreListItem()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsBedrockMemoryStoreListItem::with(
     *   id: ...,
     *   archivedAt: ...,
     *   createdAt: ...,
     *   createdByMe: ...,
     *   name: ...,
     *   resourceARN: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsBedrockMemoryStoreListItem())
     *   ->withID(...)
     *   ->withArchivedAt(...)
     *   ->withCreatedAt(...)
     *   ->withCreatedByMe(...)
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
     */
    public static function with(
        string $id,
        ?\DateTimeInterface $archivedAt,
        \DateTimeInterface $createdAt,
        bool $createdByMe,
        string $name,
        ?string $resourceARN,
        \DateTimeInterface $updatedAt,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['archivedAt'] = $archivedAt;
        $self['createdAt'] = $createdAt;
        $self['createdByMe'] = $createdByMe;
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
     * When the memory store was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * True when the caller that made this list request created the memory store. Otherwise false.
     */
    public function withCreatedByMe(bool $createdByMe): self
    {
        $self = clone $this;
        $self['createdByMe'] = $createdByMe;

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
