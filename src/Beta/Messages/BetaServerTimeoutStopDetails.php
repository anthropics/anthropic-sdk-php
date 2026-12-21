<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The response reached the server timeout.
 *
 * @phpstan-import-type BetaStopDetailsResumptionShape from \Anthropic\Beta\Messages\BetaStopDetailsResumption
 * @phpstan-import-type BetaStopDetailsResumptionVariants from \Anthropic\Beta\Messages\BetaStopDetailsResumption
 *
 * @phpstan-type BetaServerTimeoutStopDetailsShape = array{
 *   resumption: BetaStopDetailsResumptionShape, type: 'server_timeout'
 * }
 */
final class BetaServerTimeoutStopDetails implements BaseModel
{
    /** @use SdkModel<BetaServerTimeoutStopDetailsShape> */
    use SdkModel;

    /** @var 'server_timeout' $type */
    #[Required(type: new ConstantOf('server_timeout'))]
    public string $type = 'server_timeout';

    /**
     * Whether this stop has a token.
     *
     * @var BetaStopDetailsResumptionVariants $resumption
     */
    #[Required(union: BetaStopDetailsResumption::class)]
    public BetaResumptionAvailable|BetaResumptionUnavailable $resumption;

    /**
     * `new BetaServerTimeoutStopDetails()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaServerTimeoutStopDetails::with(resumption: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaServerTimeoutStopDetails())->withResumption(...)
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
     * @param 'server_timeout' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
