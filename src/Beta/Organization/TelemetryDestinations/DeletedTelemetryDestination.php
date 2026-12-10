<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\TelemetryDestinations;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Confirmation that a destination was deleted.
 *
 * @phpstan-type DeletedTelemetryDestinationShape = array{
 *   id: string,
 *   telemetryDestinationID: string,
 *   type: 'telemetry_destination_deleted',
 * }
 */
final class DeletedTelemetryDestination implements BaseModel
{
    /** @use SdkModel<DeletedTelemetryDestinationShape> */
    use SdkModel;

    /** @var 'telemetry_destination_deleted' $type */
    #[Required(type: new ConstantOf('telemetry_destination_deleted'))]
    public string $type = 'telemetry_destination_deleted';

    /**
     * @deprecated Use `telemetry_destination_id` instead; `id` always has the same value.
     *
     * ID of the deleted destination (`tdst_...`).
     */
    #[Required]
    public string $id;

    /**
     * ID of the deleted destination (`tdst_...`).
     */
    #[Required('telemetry_destination_id')]
    public string $telemetryDestinationID;

    /**
     * `new DeletedTelemetryDestination()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DeletedTelemetryDestination::with(id: ..., telemetryDestinationID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DeletedTelemetryDestination())
     *   ->withID(...)
     *   ->withTelemetryDestinationID(...)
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
        string $telemetryDestinationID,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['telemetryDestinationID'] = $telemetryDestinationID;

        return $self;
    }

    /**
     * ID of the deleted destination (`tdst_...`).
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * ID of the deleted destination (`tdst_...`).
     */
    public function withTelemetryDestinationID(
        string $telemetryDestinationID
    ): self {
        $self = clone $this;
        $self['telemetryDestinationID'] = $telemetryDestinationID;

        return $self;
    }

    /**
     * @param 'telemetry_destination_deleted' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
