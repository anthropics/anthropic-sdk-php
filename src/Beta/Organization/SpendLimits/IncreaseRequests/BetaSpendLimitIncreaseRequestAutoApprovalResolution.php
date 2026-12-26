<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\SpendLimits\IncreaseRequests;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The request was approved automatically under the organization's
 * auto-approval setting. The member's per-user limit for the request's
 * `period` was raised by a fixed amount for the rest of that period. While
 * the raise is in place, that limit's `auto_raise` field says when it
 * expires.
 *
 * @phpstan-type BetaSpendLimitIncreaseRequestAutoApprovalResolutionShape = array{
 *   amount: string,
 *   currency: string,
 *   increaseAmount: string,
 *   type: 'auto_approval',
 * }
 */
final class BetaSpendLimitIncreaseRequestAutoApprovalResolution implements BaseModel
{
    /** @use SdkModel<BetaSpendLimitIncreaseRequestAutoApprovalResolutionShape> */
    use SdkModel;

    /**
     * Always `auto_approval` for this variant.
     *
     * @var 'auto_approval' $type
     */
    #[Required(type: new ConstantOf('auto_approval'))]
    public string $type = 'auto_approval';

    /**
     * The per-user limit the approval set, as a non-negative integer decimal string in the minor unit of `currency`.
     */
    #[Required]
    public string $amount;

    /**
     * ISO 4217 code of the currency of `amount` and `increase_amount`.
     */
    #[Required]
    public string $currency;

    /**
     * What the approval added to the limit that stopped the member, as a non-negative integer decimal string in the minor unit of `currency`.
     */
    #[Required('increase_amount')]
    public string $increaseAmount;

    /**
     * `new BetaSpendLimitIncreaseRequestAutoApprovalResolution()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaSpendLimitIncreaseRequestAutoApprovalResolution::with(
     *   amount: ...,
     *   currency: ...,
     *   increaseAmount: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaSpendLimitIncreaseRequestAutoApprovalResolution())
     *   ->withAmount(...)
     *   ->withCurrency(...)
     *   ->withIncreaseAmount(...)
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
        string $amount,
        string $currency,
        string $increaseAmount,
    ): self {
        $self = new self;

        $self['amount'] = $amount;
        $self['currency'] = $currency;
        $self['increaseAmount'] = $increaseAmount;

        return $self;
    }

    /**
     * The per-user limit the approval set, as a non-negative integer decimal string in the minor unit of `currency`.
     */
    public function withAmount(string $amount): self
    {
        $self = clone $this;
        $self['amount'] = $amount;

        return $self;
    }

    /**
     * ISO 4217 code of the currency of `amount` and `increase_amount`.
     */
    public function withCurrency(string $currency): self
    {
        $self = clone $this;
        $self['currency'] = $currency;

        return $self;
    }

    /**
     * What the approval added to the limit that stopped the member, as a non-negative integer decimal string in the minor unit of `currency`.
     */
    public function withIncreaseAmount(string $increaseAmount): self
    {
        $self = clone $this;
        $self['increaseAmount'] = $increaseAmount;

        return $self;
    }

    /**
     * Always `auto_approval` for this variant.
     *
     * @param 'auto_approval' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
