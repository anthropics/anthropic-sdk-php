<?php

declare(strict_types=1);

namespace Anthropic\Beta\Sessions\Resources;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Confirmation of resource deletion.
 *
 * @phpstan-type ManagedAgentsDeleteSessionResourceShape = array{
 *   id: string, sessionResourceID: string, type: 'session_resource_deleted'
 * }
 */
final class ManagedAgentsDeleteSessionResource implements BaseModel
{
    /** @use SdkModel<ManagedAgentsDeleteSessionResourceShape> */
    use SdkModel;

    /** @var 'session_resource_deleted' $type */
    #[Required(type: new ConstantOf('session_resource_deleted'))]
    public string $type = 'session_resource_deleted';

    /**
     * @deprecated Use `session_resource_id` instead; `id` always has the same value.
     */
    #[Required]
    public string $id;

    /**
     * ID of the deleted session resource.
     */
    #[Required('session_resource_id')]
    public string $sessionResourceID;

    /**
     * `new ManagedAgentsDeleteSessionResource()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsDeleteSessionResource::with(id: ..., sessionResourceID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsDeleteSessionResource())
     *   ->withID(...)
     *   ->withSessionResourceID(...)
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
    public static function with(string $id, string $sessionResourceID): self
    {
        $self = new self;

        $self['id'] = $id;
        $self['sessionResourceID'] = $sessionResourceID;

        return $self;
    }

    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * ID of the deleted session resource.
     */
    public function withSessionResourceID(string $sessionResourceID): self
    {
        $self = clone $this;
        $self['sessionResourceID'] = $sessionResourceID;

        return $self;
    }

    /**
     * @param 'session_resource_deleted' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
