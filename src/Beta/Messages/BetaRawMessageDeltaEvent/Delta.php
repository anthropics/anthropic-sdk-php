<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages\BetaRawMessageDeltaEvent;

use Anthropic\Beta\Messages\BetaCompactionStopDetails;
use Anthropic\Beta\Messages\BetaContainer;
use Anthropic\Beta\Messages\BetaEndTurnStopDetails;
use Anthropic\Beta\Messages\BetaMaxTokensStopDetails;
use Anthropic\Beta\Messages\BetaModelContextWindowExceededStopDetails;
use Anthropic\Beta\Messages\BetaPauseStopDetails;
use Anthropic\Beta\Messages\BetaRefusalStopDetails;
use Anthropic\Beta\Messages\BetaSchemaEnforcementFailedStopDetails;
use Anthropic\Beta\Messages\BetaServerTimeoutStopDetails;
use Anthropic\Beta\Messages\BetaStopDetails;
use Anthropic\Beta\Messages\BetaStopReason;
use Anthropic\Beta\Messages\BetaStopSequenceStopDetails;
use Anthropic\Beta\Messages\BetaToolUseStopDetails;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * @phpstan-import-type BetaContainerShape from \Anthropic\Beta\Messages\BetaContainer
 * @phpstan-import-type BetaStopDetailsShape from \Anthropic\Beta\Messages\BetaStopDetails
 * @phpstan-import-type BetaStopDetailsVariants from \Anthropic\Beta\Messages\BetaStopDetails
 *
 * @phpstan-type DeltaShape = array{
 *   container: null|BetaContainer|BetaContainerShape,
 *   stopDetails: BetaStopDetailsShape|null,
 *   stopReason: null|BetaStopReason|value-of<BetaStopReason>,
 *   stopSequence: string|null,
 * }
 */
final class Delta implements BaseModel
{
    /** @use SdkModel<DeltaShape> */
    use SdkModel;

    /**
     * Information about the container used in this request.
     *
     * This will be non-null if a container tool (e.g. code execution) was used.
     */
    #[Required]
    public ?BetaContainer $container;

    /**
     * Structured information about why model output stopped.
     *
     * This is `null` when the `stop_reason` has no additional detail to report.
     *
     * @var BetaStopDetailsVariants|null $stopDetails
     */
    #[Required('stop_details', union: BetaStopDetails::class)]
    public BetaRefusalStopDetails|BetaPauseStopDetails|BetaMaxTokensStopDetails|BetaServerTimeoutStopDetails|BetaEndTurnStopDetails|BetaToolUseStopDetails|BetaStopSequenceStopDetails|BetaCompactionStopDetails|BetaModelContextWindowExceededStopDetails|BetaSchemaEnforcementFailedStopDetails|null $stopDetails;

    /** @var value-of<BetaStopReason>|null $stopReason */
    #[Required('stop_reason', enum: BetaStopReason::class)]
    public ?string $stopReason;

    #[Required('stop_sequence')]
    public ?string $stopSequence;

    /**
     * `new Delta()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Delta::with(
     *   container: ...,
     *   stopDetails: ...,
     *   stopReason: ...,
     *   stopSequence: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Delta())
     *   ->withContainer(...)
     *   ->withStopDetails(...)
     *   ->withStopReason(...)
     *   ->withStopSequence(...)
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
     * @param BetaContainer|BetaContainerShape|null $container
     * @param BetaStopDetailsShape|null $stopDetails
     * @param BetaStopReason|value-of<BetaStopReason>|null $stopReason
     */
    public static function with(
        BetaContainer|array|null $container,
        BetaRefusalStopDetails|array|BetaPauseStopDetails|BetaMaxTokensStopDetails|BetaServerTimeoutStopDetails|BetaEndTurnStopDetails|BetaToolUseStopDetails|BetaStopSequenceStopDetails|BetaCompactionStopDetails|BetaModelContextWindowExceededStopDetails|BetaSchemaEnforcementFailedStopDetails|null $stopDetails,
        BetaStopReason|string|null $stopReason,
        ?string $stopSequence,
    ): self {
        $self = new self;

        $self['container'] = $container;
        $self['stopDetails'] = $stopDetails;
        $self['stopReason'] = $stopReason;
        $self['stopSequence'] = $stopSequence;

        return $self;
    }

    /**
     * Information about the container used in this request.
     *
     * This will be non-null if a container tool (e.g. code execution) was used.
     *
     * @param BetaContainer|BetaContainerShape|null $container
     */
    public function withContainer(BetaContainer|array|null $container): self
    {
        $self = clone $this;
        $self['container'] = $container;

        return $self;
    }

    /**
     * Structured information about why model output stopped.
     *
     * This is `null` when the `stop_reason` has no additional detail to report.
     *
     * @param BetaStopDetailsShape|null $stopDetails
     */
    public function withStopDetails(
        BetaRefusalStopDetails|array|BetaPauseStopDetails|BetaMaxTokensStopDetails|BetaServerTimeoutStopDetails|BetaEndTurnStopDetails|BetaToolUseStopDetails|BetaStopSequenceStopDetails|BetaCompactionStopDetails|BetaModelContextWindowExceededStopDetails|BetaSchemaEnforcementFailedStopDetails|null $stopDetails,
    ): self {
        $self = clone $this;
        $self['stopDetails'] = $stopDetails;

        return $self;
    }

    /**
     * @param BetaStopReason|value-of<BetaStopReason>|null $stopReason
     */
    public function withStopReason(BetaStopReason|string|null $stopReason): self
    {
        $self = clone $this;
        $self['stopReason'] = $stopReason;

        return $self;
    }

    public function withStopSequence(?string $stopSequence): self
    {
        $self = clone $this;
        $self['stopSequence'] = $stopSequence;

        return $self;
    }
}
