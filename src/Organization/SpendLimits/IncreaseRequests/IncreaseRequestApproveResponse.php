<?php

declare(strict_types=1);

namespace Anthropic\Organization\SpendLimits\IncreaseRequests;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;
use Anthropic\Organization\SpendLimits\SpendLimit;
use Anthropic\Organization\SpendLimits\SpendLimitPeriod;
use Anthropic\Organization\SpendLimits\SpendLimitScopedAPIKeyActor;
use Anthropic\Organization\SpendLimits\SpendLimitUserActor;
use Anthropic\Organization\SpendLimits\SpendSummary;

/**
 * @phpstan-import-type SpendLimitIncreaseRequestActorShape from \Anthropic\Organization\SpendLimits\IncreaseRequests\SpendLimitIncreaseRequestActor
 * @phpstan-import-type SpendLimitIncreaseRequestResolutionShape from \Anthropic\Organization\SpendLimits\IncreaseRequests\SpendLimitIncreaseRequestResolution
 * @phpstan-import-type SpendLimitIncreaseRequestResolvedByShape from \Anthropic\Organization\SpendLimits\IncreaseRequests\SpendLimitIncreaseRequestResolvedBy
 * @phpstan-import-type SpendLimitShape from \Anthropic\Organization\SpendLimits\SpendLimit
 * @phpstan-import-type SpendSummaryShape from \Anthropic\Organization\SpendLimits\SpendSummary
 * @phpstan-import-type SpendLimitIncreaseRequestActorVariants from \Anthropic\Organization\SpendLimits\IncreaseRequests\SpendLimitIncreaseRequestActor
 * @phpstan-import-type SpendLimitIncreaseRequestResolutionVariants from \Anthropic\Organization\SpendLimits\IncreaseRequests\SpendLimitIncreaseRequestResolution
 * @phpstan-import-type SpendLimitIncreaseRequestResolvedByVariants from \Anthropic\Organization\SpendLimits\IncreaseRequests\SpendLimitIncreaseRequestResolvedBy
 *
 * @phpstan-type IncreaseRequestApproveResponseShape = array{
 *   id: string,
 *   actor: SpendLimitIncreaseRequestActorShape,
 *   createdAt: \DateTimeInterface,
 *   period: SpendLimitPeriod|value-of<SpendLimitPeriod>,
 *   resolution: SpendLimitIncreaseRequestResolutionShape|null,
 *   resolvedAt: \DateTimeInterface|null,
 *   resolvedBy: SpendLimitIncreaseRequestResolvedByShape|null,
 *   spendLimit: null|SpendLimit|SpendLimitShape,
 *   spendSummary: null|SpendSummary|SpendSummaryShape,
 *   status: SpendLimitIncreaseRequestStatus|value-of<SpendLimitIncreaseRequestStatus>,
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
     * @var SpendLimitIncreaseRequestActorVariants $actor
     */
    #[Required(union: SpendLimitIncreaseRequestActor::class)]
    public SpendLimitUserActor|SpendLimitScopedAPIKeyActor $actor;

    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /** @var value-of<SpendLimitPeriod> $period */
    #[Required(enum: SpendLimitPeriod::class)]
    public string $period;

    /**
     * How the request was resolved, or `null` while it is pending.
     *
     * @var SpendLimitIncreaseRequestResolutionVariants|null $resolution
     */
    #[Required(union: SpendLimitIncreaseRequestResolution::class)]
    public SpendLimitIncreaseRequestDecisionResolution|SpendLimitIncreaseRequestAutoApprovalResolution|null $resolution;

    #[Required('resolved_at')]
    public ?\DateTimeInterface $resolvedAt;

    /**
     * Who approved or denied the increase request.
     *
     * @var SpendLimitIncreaseRequestResolvedByVariants|null $resolvedBy
     */
    #[Required(
        'resolved_by',
        union: SpendLimitIncreaseRequestResolvedBy::class,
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

    /** @var value-of<SpendLimitIncreaseRequestStatus> $status */
    #[Required(enum: SpendLimitIncreaseRequestStatus::class)]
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
     * @param SpendLimitIncreaseRequestActorShape $actor
     * @param SpendLimitPeriod|value-of<SpendLimitPeriod> $period
     * @param SpendLimitIncreaseRequestResolutionShape|null $resolution
     * @param SpendLimitIncreaseRequestResolvedByShape|null $resolvedBy
     * @param SpendLimit|SpendLimitShape|null $spendLimit
     * @param SpendSummary|SpendSummaryShape|null $spendSummary
     * @param SpendLimitIncreaseRequestStatus|value-of<SpendLimitIncreaseRequestStatus> $status
     */
    public static function with(
        string $id,
        SpendLimitUserActor|array|SpendLimitScopedAPIKeyActor $actor,
        \DateTimeInterface $createdAt,
        SpendLimitPeriod|string $period,
        SpendLimitIncreaseRequestDecisionResolution|array|SpendLimitIncreaseRequestAutoApprovalResolution|null $resolution,
        ?\DateTimeInterface $resolvedAt,
        SpendLimitUserActor|array|SpendLimitScopedAPIKeyActor|null $resolvedBy,
        SpendLimit|array|null $spendLimit,
        SpendSummary|array|null $spendSummary,
        SpendLimitIncreaseRequestStatus|string $status,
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
     * @param SpendLimitIncreaseRequestActorShape $actor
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
     * @param SpendLimitIncreaseRequestResolutionShape|null $resolution
     */
    public function withResolution(
        SpendLimitIncreaseRequestDecisionResolution|array|SpendLimitIncreaseRequestAutoApprovalResolution|null $resolution,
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
     * @param SpendLimitIncreaseRequestResolvedByShape|null $resolvedBy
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
     * @param SpendLimitIncreaseRequestStatus|value-of<SpendLimitIncreaseRequestStatus> $status
     */
    public function withStatus(
        SpendLimitIncreaseRequestStatus|string $status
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
