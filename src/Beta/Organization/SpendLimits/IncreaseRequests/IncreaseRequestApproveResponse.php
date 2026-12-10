<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\SpendLimits\IncreaseRequests;

use Anthropic\Beta\Organization\SpendLimits\SpendLimit;
use Anthropic\Beta\Organization\SpendLimits\SpendLimitPeriod;
use Anthropic\Beta\Organization\SpendLimits\SpendLimitScopedAPIKeyActor;
use Anthropic\Beta\Organization\SpendLimits\SpendLimitUserActor;
use Anthropic\Beta\Organization\SpendLimits\SpendSummary;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-import-type BetaSpendLimitIncreaseRequestActorShape from \Anthropic\Beta\Organization\SpendLimits\IncreaseRequests\BetaSpendLimitIncreaseRequestActor
 * @phpstan-import-type BetaSpendLimitIncreaseRequestResolutionShape from \Anthropic\Beta\Organization\SpendLimits\IncreaseRequests\BetaSpendLimitIncreaseRequestResolution
 * @phpstan-import-type BetaSpendLimitIncreaseRequestResolvedByShape from \Anthropic\Beta\Organization\SpendLimits\IncreaseRequests\BetaSpendLimitIncreaseRequestResolvedBy
 * @phpstan-import-type SpendLimitShape from \Anthropic\Beta\Organization\SpendLimits\SpendLimit
 * @phpstan-import-type SpendSummaryShape from \Anthropic\Beta\Organization\SpendLimits\SpendSummary
 * @phpstan-import-type BetaSpendLimitIncreaseRequestActorVariants from \Anthropic\Beta\Organization\SpendLimits\IncreaseRequests\BetaSpendLimitIncreaseRequestActor
 * @phpstan-import-type BetaSpendLimitIncreaseRequestResolutionVariants from \Anthropic\Beta\Organization\SpendLimits\IncreaseRequests\BetaSpendLimitIncreaseRequestResolution
 * @phpstan-import-type BetaSpendLimitIncreaseRequestResolvedByVariants from \Anthropic\Beta\Organization\SpendLimits\IncreaseRequests\BetaSpendLimitIncreaseRequestResolvedBy
 *
 * @phpstan-type IncreaseRequestApproveResponseShape = array{
 *   id: string,
 *   actor: BetaSpendLimitIncreaseRequestActorShape,
 *   createdAt: \DateTimeInterface,
 *   period: SpendLimitPeriod|value-of<SpendLimitPeriod>,
 *   resolution: BetaSpendLimitIncreaseRequestResolutionShape|null,
 *   resolvedAt: \DateTimeInterface|null,
 *   resolvedBy: BetaSpendLimitIncreaseRequestResolvedByShape|null,
 *   spendLimit: null|SpendLimit|SpendLimitShape,
 *   spendSummary: null|SpendSummary|SpendSummaryShape,
 *   status: BetaSpendLimitIncreaseRequestStatus|value-of<BetaSpendLimitIncreaseRequestStatus>,
 *   type: 'spend_limit_increase_request',
 * }
 */
final class IncreaseRequestApproveResponse implements BaseModel
{
    /** @use SdkModel<IncreaseRequestApproveResponseShape> */
    use SdkModel;

    /** @var 'spend_limit_increase_request' $type */
    #[Required(type: new ConstantOf('spend_limit_increase_request'))]
    public string $type = 'spend_limit_increase_request';

    #[Required]
    public string $id;

    /**
     * Who submitted the increase request.
     *
     * @var BetaSpendLimitIncreaseRequestActorVariants $actor
     */
    #[Required(union: BetaSpendLimitIncreaseRequestActor::class)]
    public SpendLimitUserActor|SpendLimitScopedAPIKeyActor $actor;

    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /** @var value-of<SpendLimitPeriod> $period */
    #[Required(enum: SpendLimitPeriod::class)]
    public string $period;

    /**
     * How the request was resolved, or `null` while it is pending.
     *
     * @var BetaSpendLimitIncreaseRequestResolutionVariants|null $resolution
     */
    #[Required(union: BetaSpendLimitIncreaseRequestResolution::class)]
    public BetaSpendLimitIncreaseRequestDecisionResolution|BetaSpendLimitIncreaseRequestAutoApprovalResolution|null $resolution;

    #[Required('resolved_at')]
    public ?\DateTimeInterface $resolvedAt;

    /**
     * Who approved or denied the increase request.
     *
     * @var BetaSpendLimitIncreaseRequestResolvedByVariants|null $resolvedBy
     */
    #[Required(
        'resolved_by',
        union: BetaSpendLimitIncreaseRequestResolvedBy::class,
    )]
    public SpendLimitUserActor|SpendLimitScopedAPIKeyActor|null $resolvedBy;

    /**
     * A configured spend limit: a cap on metered spend for one scope and period.
     */
    #[Required('spend_limit')]
    public ?SpendLimit $spendLimit;

    /**
     * Per-member effective-limit report row (`GET /spend_limits/effective`).
     */
    #[Required('spend_summary')]
    public ?SpendSummary $spendSummary;

    /** @var value-of<BetaSpendLimitIncreaseRequestStatus> $status */
    #[Required(enum: BetaSpendLimitIncreaseRequestStatus::class)]
    public string $status;

    /**
     * `new IncreaseRequestApproveResponse()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IncreaseRequestApproveResponse::with(
     *   id: ...,
     *   actor: ...,
     *   createdAt: ...,
     *   period: ...,
     *   resolution: ...,
     *   resolvedAt: ...,
     *   resolvedBy: ...,
     *   spendLimit: ...,
     *   spendSummary: ...,
     *   status: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IncreaseRequestApproveResponse())
     *   ->withID(...)
     *   ->withActor(...)
     *   ->withCreatedAt(...)
     *   ->withPeriod(...)
     *   ->withResolution(...)
     *   ->withResolvedAt(...)
     *   ->withResolvedBy(...)
     *   ->withSpendLimit(...)
     *   ->withSpendSummary(...)
     *   ->withStatus(...)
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
     * @param BetaSpendLimitIncreaseRequestActorShape $actor
     * @param SpendLimitPeriod|value-of<SpendLimitPeriod> $period
     * @param BetaSpendLimitIncreaseRequestResolutionShape|null $resolution
     * @param BetaSpendLimitIncreaseRequestResolvedByShape|null $resolvedBy
     * @param SpendLimit|SpendLimitShape|null $spendLimit
     * @param SpendSummary|SpendSummaryShape|null $spendSummary
     * @param BetaSpendLimitIncreaseRequestStatus|value-of<BetaSpendLimitIncreaseRequestStatus> $status
     */
    public static function with(
        string $id,
        SpendLimitUserActor|array|SpendLimitScopedAPIKeyActor $actor,
        \DateTimeInterface $createdAt,
        SpendLimitPeriod|string $period,
        BetaSpendLimitIncreaseRequestDecisionResolution|array|BetaSpendLimitIncreaseRequestAutoApprovalResolution|null $resolution,
        ?\DateTimeInterface $resolvedAt,
        SpendLimitUserActor|array|SpendLimitScopedAPIKeyActor|null $resolvedBy,
        SpendLimit|array|null $spendLimit,
        SpendSummary|array|null $spendSummary,
        BetaSpendLimitIncreaseRequestStatus|string $status,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['actor'] = $actor;
        $self['createdAt'] = $createdAt;
        $self['period'] = $period;
        $self['resolution'] = $resolution;
        $self['resolvedAt'] = $resolvedAt;
        $self['resolvedBy'] = $resolvedBy;
        $self['spendLimit'] = $spendLimit;
        $self['spendSummary'] = $spendSummary;
        $self['status'] = $status;

        return $self;
    }

    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Who submitted the increase request.
     *
     * @param BetaSpendLimitIncreaseRequestActorShape $actor
     */
    public function withActor(
        SpendLimitUserActor|array|SpendLimitScopedAPIKeyActor $actor
    ): self {
        $self = clone $this;
        $self['actor'] = $actor;

        return $self;
    }

    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * @param SpendLimitPeriod|value-of<SpendLimitPeriod> $period
     */
    public function withPeriod(SpendLimitPeriod|string $period): self
    {
        $self = clone $this;
        $self['period'] = $period;

        return $self;
    }

    /**
     * How the request was resolved, or `null` while it is pending.
     *
     * @param BetaSpendLimitIncreaseRequestResolutionShape|null $resolution
     */
    public function withResolution(
        BetaSpendLimitIncreaseRequestDecisionResolution|array|BetaSpendLimitIncreaseRequestAutoApprovalResolution|null $resolution,
    ): self {
        $self = clone $this;
        $self['resolution'] = $resolution;

        return $self;
    }

    public function withResolvedAt(?\DateTimeInterface $resolvedAt): self
    {
        $self = clone $this;
        $self['resolvedAt'] = $resolvedAt;

        return $self;
    }

    /**
     * Who approved or denied the increase request.
     *
     * @param BetaSpendLimitIncreaseRequestResolvedByShape|null $resolvedBy
     */
    public function withResolvedBy(
        SpendLimitUserActor|array|SpendLimitScopedAPIKeyActor|null $resolvedBy
    ): self {
        $self = clone $this;
        $self['resolvedBy'] = $resolvedBy;

        return $self;
    }

    /**
     * A configured spend limit: a cap on metered spend for one scope and period.
     *
     * @param SpendLimit|SpendLimitShape|null $spendLimit
     */
    public function withSpendLimit(SpendLimit|array|null $spendLimit): self
    {
        $self = clone $this;
        $self['spendLimit'] = $spendLimit;

        return $self;
    }

    /**
     * Per-member effective-limit report row (`GET /spend_limits/effective`).
     *
     * @param SpendSummary|SpendSummaryShape|null $spendSummary
     */
    public function withSpendSummary(
        SpendSummary|array|null $spendSummary
    ): self {
        $self = clone $this;
        $self['spendSummary'] = $spendSummary;

        return $self;
    }

    /**
     * @param BetaSpendLimitIncreaseRequestStatus|value-of<BetaSpendLimitIncreaseRequestStatus> $status
     */
    public function withStatus(
        BetaSpendLimitIncreaseRequestStatus|string $status
    ): self {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * @param 'spend_limit_increase_request' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
