<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The response reached `max_tokens`.
 *
 * @phpstan-import-type BetaStopDetailsResumptionShape from \Anthropic\Beta\Messages\BetaStopDetailsResumption
 * @phpstan-import-type BetaStopDetailsResumptionVariants from \Anthropic\Beta\Messages\BetaStopDetailsResumption
 *
 * @phpstan-type BetaMaxTokensStopDetailsShape = array{
 *   resumption: BetaStopDetailsResumptionShape, type: 'max_tokens'
 * }
 */
final class BetaMaxTokensStopDetails implements BaseModel
{
    /** @use SdkModel<BetaMaxTokensStopDetailsShape> */
    use SdkModel;

    /** @var 'max_tokens' $type */
    #[Required(type: new ConstantOf('max_tokens'))]
    public string $type = 'max_tokens';

    /**
     * Whether this stop has a token.
     *
     * @var BetaStopDetailsResumptionVariants $resumption
     */
    #[Required(union: BetaStopDetailsResumption::class)]
    public BetaResumptionAvailable|BetaResumptionUnavailable $resumption;

    /**
     * `new BetaMaxTokensStopDetails()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaMaxTokensStopDetails::with(resumption: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaMaxTokensStopDetails())->withResumption(...)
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
     * @param 'max_tokens' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
