<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\SpendLimits;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The member had a per-user limit before the raise. The revert restores
 * this amount.
 *
 * @phpstan-type SpendLimitAutoRaiseRevertsToAmountShape = array{
 *   amount: string, type: 'amount'
 * }
 */
final class SpendLimitAutoRaiseRevertsToAmount implements BaseModel
{
    /** @use SdkModel<SpendLimitAutoRaiseRevertsToAmountShape> */
    use SdkModel;

    /**
     * Always `amount` for this variant.
     *
     * @var 'amount' $type
     */
    #[Required(type: new ConstantOf('amount'))]
    public string $type = 'amount';

    /**
     * The per-user limit the member had before the raise, as a non-negative integer decimal string in the minor unit of the limit's `currency`.
     */
    #[Required]
    public string $amount;

    /**
     * `new SpendLimitAutoRaiseRevertsToAmount()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SpendLimitAutoRaiseRevertsToAmount::with(amount: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SpendLimitAutoRaiseRevertsToAmount())->withAmount(...)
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
    public static function with(string $amount): self
    {
        $self = new self;

        $self['amount'] = $amount;

        return $self;
    }

    /**
     * The per-user limit the member had before the raise, as a non-negative integer decimal string in the minor unit of the limit's `currency`.
     */
    public function withAmount(string $amount): self
    {
        $self = clone $this;
        $self['amount'] = $amount;

        return $self;
    }

    /**
     * Always `amount` for this variant.
     *
     * @param 'amount' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
