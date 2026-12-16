<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\TelemetryDestinations;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * The most recent delivery results that the API records for a telemetry destination.
 *
 * Changes to the destination's configuration or state don't reset these fields. Changes to these fields don't change `updated_at`. The values can lag behind the latest deliveries.
 *
 * See the [OpenTelemetry export guide](https://platform.claude.com/docs/en/manage-claude/opentelemetry/api#delivery-and-health) to learn how the API delivers spans and when it disables a destination.
 *
 * @phpstan-import-type TelemetryDestinationSignalDeliveryHealthShape from \Anthropic\Beta\Organization\TelemetryDestinations\TelemetryDestinationSignalDeliveryHealth
 *
 * @phpstan-type TelemetryDestinationDeliveryHealthShape = array{
 *   traces: TelemetryDestinationSignalDeliveryHealth|TelemetryDestinationSignalDeliveryHealthShape,
 * }
 */
final class TelemetryDestinationDeliveryHealth implements BaseModel
{
    /** @use SdkModel<TelemetryDestinationDeliveryHealthShape> */
    use SdkModel;

    /**
     * The most recent results of the deliveries of spans to this destination.
     */
    #[Required]
    public TelemetryDestinationSignalDeliveryHealth $traces;

    /**
     * `new TelemetryDestinationDeliveryHealth()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * TelemetryDestinationDeliveryHealth::with(traces: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new TelemetryDestinationDeliveryHealth())->withTraces(...)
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
     * @param TelemetryDestinationSignalDeliveryHealth|TelemetryDestinationSignalDeliveryHealthShape $traces
     */
    public static function with(
        TelemetryDestinationSignalDeliveryHealth|array $traces
    ): self {
        $self = new self;

        $self['traces'] = $traces;

        return $self;
    }

    /**
     * The most recent results of the deliveries of spans to this destination.
     *
     * @param TelemetryDestinationSignalDeliveryHealth|TelemetryDestinationSignalDeliveryHealthShape $traces
     */
    public function withTraces(
        TelemetryDestinationSignalDeliveryHealth|array $traces
    ): self {
        $self = clone $this;
        $self['traces'] = $traces;

        return $self;
    }
}
