<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A memory store attached to a `session`, as the list of sessions on Amazon Bedrock returns it: the type tag and the two IDs only. Retrieve the session to read the resource's other fields.
 *
 * @phpstan-type ManagedAgentsBedrockSessionListItemMemoryStoreResourceShape = array{
 *   id: string, memoryStoreID: string, type: 'memory_store'
 * }
 */
final class ManagedAgentsBedrockSessionListItemMemoryStoreResource implements BaseModel
{
    /** @use SdkModel<ManagedAgentsBedrockSessionListItemMemoryStoreResourceShape> */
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
     * ID of the attached memory store (`memstore_...`).
     */
    #[Required('memory_store_id')]
    public string $memoryStoreID;

    /**
     * `new ManagedAgentsBedrockSessionListItemMemoryStoreResource()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsBedrockSessionListItemMemoryStoreResource::with(
     *   id: ...,
     *   memoryStoreID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsBedrockSessionListItemMemoryStoreResource())
     *   ->withID(...)
     *   ->withMemoryStoreID(...)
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
    public static function with(string $id, string $memoryStoreID): self
    {
        $self = new self;

        $self['id'] = $id;
        $self['memoryStoreID'] = $memoryStoreID;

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
     * ID of the attached memory store (`memstore_...`).
     */
    public function withMemoryStoreID(string $memoryStoreID): self
    {
        $self = clone $this;
        $self['memoryStoreID'] = $memoryStoreID;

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
}
