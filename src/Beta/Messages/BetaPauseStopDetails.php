<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The server paused the turn. The caller continues it by sending the request again with the response's content at the end of `messages` in an `assistant` message. That request also sends the token, or disables `resumption`.
 *
 * @phpstan-import-type BetaStopDetailsResumptionShape from \Anthropic\Beta\Messages\BetaStopDetailsResumption
 * @phpstan-import-type BetaStopDetailsResumptionVariants from \Anthropic\Beta\Messages\BetaStopDetailsResumption
 *
 * @phpstan-type BetaPauseStopDetailsShape = array{
 *   resumption: BetaStopDetailsResumptionShape, type: 'pause_turn'
 * }
 */
final class BetaPauseStopDetails implements BaseModel
{
    /** @use SdkModel<BetaPauseStopDetailsShape> */
    use SdkModel;

    /** @var 'pause_turn' $type */
    #[Required(type: new ConstantOf('pause_turn'))]
    public string $type = 'pause_turn';

    /**
     * Whether this stop has a token.
     *
     * @var BetaStopDetailsResumptionVariants $resumption
     */
    #[Required(union: BetaStopDetailsResumption::class)]
    public BetaResumptionAvailable|BetaResumptionUnavailable $resumption;

    /**
     * `new BetaPauseStopDetails()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaPauseStopDetails::with(resumption: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaPauseStopDetails())->withResumption(...)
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
     * @param BetaStopDetailsResumptionShape $resumption
     */
    public static function with(
        BetaResumptionAvailable|array|BetaResumptionUnavailable $resumption
    ): self {
        $self = new self;

        $self['resumption'] = $resumption;

        return $self;
    }

    /**
     * Whether this stop has a token.
     *
     * @param BetaStopDetailsResumptionShape $resumption
     */
    public function withResumption(
        BetaResumptionAvailable|array|BetaResumptionUnavailable $resumption
    ): self {
        $self = clone $this;
        $self['resumption'] = $resumption;

        return $self;
    }

    /**
     * @param 'pause_turn' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
