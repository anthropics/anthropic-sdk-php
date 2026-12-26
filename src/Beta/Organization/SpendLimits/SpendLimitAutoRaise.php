<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\SpendLimits;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * An automatic raise on a per-user limit, set when a member's spend-limit
 * increase request was approved automatically. Anthropic reverts the limit
 * some time after `expires_at`, unless it is set to a different amount
 * first.
 *
 * @phpstan-import-type SpendLimitAutoRaiseRevertsToShape from \Anthropic\Beta\Organization\SpendLimits\SpendLimitAutoRaiseRevertsTo
 * @phpstan-import-type SpendLimitAutoRaiseRevertsToVariants from \Anthropic\Beta\Organization\SpendLimits\SpendLimitAutoRaiseRevertsTo
 *
 * @phpstan-type SpendLimitAutoRaiseShape = array{
 *   expiresAt: \DateTimeInterface,
 *   revertsTo: SpendLimitAutoRaiseRevertsToShape,
 *   spendLimitIncreaseRequestID: string,
 * }
 */
final class SpendLimitAutoRaise implements BaseModel
{
    /** @use SdkModel<SpendLimitAutoRaiseShape> */
    use SdkModel;

    /**
     * RFC 3339 datetime at which the raise expires: the start of the limit's next period. The limit keeps the raised amount until Anthropic reverts it some time later, so this can be in the past.
     */
    #[Required('expires_at')]
    public \DateTimeInterface $expiresAt;

    /**
     * What the revert does: restore the member's earlier per-user amount, or remove this limit so an inherited one applies again.
     *
     * @var SpendLimitAutoRaiseRevertsToVariants $revertsTo
     */
    #[Required('reverts_to', union: SpendLimitAutoRaiseRevertsTo::class)]
    public SpendLimitAutoRaiseRevertsToAmount|SpendLimitAutoRaiseRevertsToInherited $revertsTo;

    /**
     * Tagged ID (`slir_...`) of the spend-limit increase request whose automatic approval set this limit.
     */
    #[Required('spend_limit_increase_request_id')]
    public string $spendLimitIncreaseRequestID;

    /**
     * `new SpendLimitAutoRaise()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * SpendLimitAutoRaise::with(
     *   expiresAt: ...,
     *   revertsTo: ...,
     *   spendLimitIncreaseRequestID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new SpendLimitAutoRaise())
     *   ->withExpiresAt(...)
     *   ->withRevertsTo(...)
     *   ->withSpendLimitIncreaseRequestID(...)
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
     * @param SpendLimitAutoRaiseRevertsToShape $revertsTo
     */
    public static function with(
        \DateTimeInterface $expiresAt,
        SpendLimitAutoRaiseRevertsToAmount|array|SpendLimitAutoRaiseRevertsToInherited $revertsTo,
        string $spendLimitIncreaseRequestID,
    ): self {
        $self = new self;

        $self['expiresAt'] = $expiresAt;
        $self['revertsTo'] = $revertsTo;
        $self['spendLimitIncreaseRequestID'] = $spendLimitIncreaseRequestID;

        return $self;
    }

    /**
     * RFC 3339 datetime at which the raise expires: the start of the limit's next period. The limit keeps the raised amount until Anthropic reverts it some time later, so this can be in the past.
     */
    public function withExpiresAt(\DateTimeInterface $expiresAt): self
    {
        $self = clone $this;
        $self['expiresAt'] = $expiresAt;

        return $self;
    }

    /**
     * What the revert does: restore the member's earlier per-user amount, or remove this limit so an inherited one applies again.
     *
     * @param SpendLimitAutoRaiseRevertsToShape $revertsTo
     */
    public function withRevertsTo(
        SpendLimitAutoRaiseRevertsToAmount|array|SpendLimitAutoRaiseRevertsToInherited $revertsTo,
    ): self {
        $self = clone $this;
        $self['revertsTo'] = $revertsTo;

        return $self;
    }

    /**
     * Tagged ID (`slir_...`) of the spend-limit increase request whose automatic approval set this limit.
     */
    public function withSpendLimitIncreaseRequestID(
        string $spendLimitIncreaseRequestID
    ): self {
        $self = clone $this;
        $self['spendLimitIncreaseRequestID'] = $spendLimitIncreaseRequestID;

        return $self;
    }
}
