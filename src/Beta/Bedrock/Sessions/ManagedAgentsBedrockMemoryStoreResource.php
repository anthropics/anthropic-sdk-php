<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions;

use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockMemoryStoreResource\Access;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A memory store attached to an agent session on Amazon Bedrock. `name` and `description` are copied from the memory store when the session is created.
 *
 * @phpstan-type ManagedAgentsBedrockMemoryStoreResourceShape = array{
 *   id: string,
 *   access: Access|value-of<Access>,
 *   createdAt: \DateTimeInterface,
 *   description: string,
 *   instructions: string|null,
 *   memoryStoreID: string,
 *   name: string,
 *   type: 'memory_store',
 *   updatedAt: \DateTimeInterface,
 * }
 */
final class ManagedAgentsBedrockMemoryStoreResource implements BaseModel
{
    /** @use SdkModel<ManagedAgentsBedrockMemoryStoreResourceShape> */
    use SdkModel;

    /** @var 'memory_store' $type */
    #[Required(type: new ConstantOf('memory_store'))]
    public string $type = 'memory_store';

    /**
     * Unique identifier of the resource.
     */
    #[Required]
    public string $id;

    /**
     * Access mode for the store. `read_write` if the request didn't set it.
     *
     * @var value-of<Access> $access
     */
    #[Required(enum: Access::class)]
    public string $access;

    /**
     * When the resource was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * Description of the memory store when the session was created. Empty string when the store has none.
     */
    #[Required]
    public string $description;

    /**
     * Per-attachment guidance for the agent on how to use this store. Null if unset.
     */
    #[Required]
    public ?string $instructions;

    /**
     * ID of the attached memory store (`memstore_...`).
     */
    #[Required('memory_store_id')]
    public string $memoryStoreID;

    /**
     * Display name of the memory store when the session was created.
     */
    #[Required]
    public string $name;

    /**
     * When the resource was last updated.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * `new ManagedAgentsBedrockMemoryStoreResource()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsBedrockMemoryStoreResource::with(
     *   id: ...,
     *   access: ...,
     *   createdAt: ...,
     *   description: ...,
     *   instructions: ...,
     *   memoryStoreID: ...,
     *   name: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsBedrockMemoryStoreResource())
     *   ->withID(...)
     *   ->withAccess(...)
     *   ->withCreatedAt(...)
     *   ->withDescription(...)
     *   ->withInstructions(...)
     *   ->withMemoryStoreID(...)
     *   ->withName(...)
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
     * @param Access|value-of<Access> $access
     */
    public static function with(
        string $id,
        Access|string $access,
        \DateTimeInterface $createdAt,
        string $description,
        ?string $instructions,
        string $memoryStoreID,
        string $name,
        \DateTimeInterface $updatedAt,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['access'] = $access;
        $self['createdAt'] = $createdAt;
        $self['description'] = $description;
        $self['instructions'] = $instructions;
        $self['memoryStoreID'] = $memoryStoreID;
        $self['name'] = $name;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * Unique identifier of the resource.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Access mode for the store. `read_write` if the request didn't set it.
     *
     * @param Access|value-of<Access> $access
     */
    public function withAccess(Access|string $access): self
    {
        $self = clone $this;
        $self['access'] = $access;

        return $self;
    }

    /**
     * When the resource was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * Description of the memory store when the session was created. Empty string when the store has none.
     */
    public function withDescription(string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * Per-attachment guidance for the agent on how to use this store. Null if unset.
     */
    public function withInstructions(?string $instructions): self
    {
        $self = clone $this;
        $self['instructions'] = $instructions;

        return $self;
    }

    /**
     * ID of the attached memory store (`memstore_...`).
     */
    public function withMemoryStoreID(string $memoryStoreID): self
    {
        $self = clone $this;
        $self['memoryStoreID'] = $memoryStoreID;

        return $self;
    }

    /**
     * Display name of the memory store when the session was created.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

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
     * When the resource was last updated.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
