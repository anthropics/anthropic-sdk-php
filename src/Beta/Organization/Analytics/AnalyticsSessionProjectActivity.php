<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Analytics;

use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Per-project activity data for a given day, for projects in the new
 * projects experience.
 *
 * @phpstan-import-type AnalyticsProjectCreatorActorShape from \Anthropic\Beta\Organization\Analytics\AnalyticsProjectCreatorActor
 *
 * @phpstan-type AnalyticsSessionProjectActivityShape = array{
 *   attributedListPrice: string|null,
 *   createdAt: \DateTimeInterface|null,
 *   createdBy: null|AnalyticsProjectCreatorActor|AnalyticsProjectCreatorActorShape,
 *   currency: string|null,
 *   distinctSessionCount: int|null,
 *   distinctUserCount: int,
 *   estimatedOverageSpend: string|null,
 *   messageCount: int,
 *   projectID: string,
 *   projectName: string|null,
 *   projectStatus: null|AnalyticsSessionProjectStatus|value-of<AnalyticsSessionProjectStatus>,
 *   product?: string|null,
 *   rbacGroupID?: string|null,
 *   rbacGroupName?: string|null,
 *   userID?: string|null,
 * }
 */
final class AnalyticsSessionProjectActivity implements BaseModel
{
    /** @use SdkModel<AnalyticsSessionProjectActivityShape> */
    use SdkModel;

    /**
     * List-price (rate-card) value of the requests sessions made in this project, as a decimal string in the minor unit of `currency`. Undiscounted, and it does not tie to billed spend. Null under the same conditions as `estimated_overage_spend`.
     */
    #[Required('attributed_list_price')]
    public ?string $attributedListPrice;

    /**
     * Project creation timestamp in RFC 3339 format. Null if no creation was recorded.
     */
    #[Required('created_at')]
    public ?\DateTimeInterface $createdAt;

    /**
     * User who created the project. Null if no creation was recorded, or if the creator's account no longer exists.
     */
    #[Required('created_by')]
    public ?AnalyticsProjectCreatorActor $createdBy;

    /**
     * Currency for this row's monetary fields (`estimated_overage_spend` and `attributed_list_price`), as an uppercase ISO-4217 code. Always "USD" when either amount is populated; null whenever both amounts are null.
     */
    #[Required]
    public ?string $currency;

    /**
     * Number of sessions (the project chat or a thread) that made at least one request to Claude. A failed or cancelled request counts only if its list price is above zero. Null on aggregated rows where a distinct count cannot be computed.
     */
    #[Required('distinct_session_count')]
    public ?int $distinctSessionCount;

    /**
     * Number of distinct users with activity in the project on the requested day, or, in date-range mode, over the requested window — recomputed as an exact distinct count over the window's per-member daily rows, never a sum of per-day values. A user has activity if they sent a message, or if a session or routine they started made a request to Claude. A failed or cancelled request counts only if its list price is above zero.
     */
    #[Required('distinct_user_count')]
    public int $distinctUserCount;

    /**
     * Estimated overage spend attributed to this project, as a decimal string in the minor unit of `currency` (cents for USD): an allocation of each member's daily post-discount, pre-credit metered overage spend on each product these sessions billed under, across that member's projects, in proportion to the list price of the requests their sessions made in each. Usage outside a project is not represented. An estimate, not a billing number. Null when spend reporting is not enabled for this organization or spend data is temporarily unavailable. Date-range rollup mode returns the window's sum.
     */
    #[Required('estimated_overage_spend')]
    public ?string $estimatedOverageSpend;

    /**
     * Number of messages users sent in the project on the requested day
     */
    #[Required('message_count')]
    public int $messageCount;

    /**
     * Tagged project identifier (e.g. `chan_...`)
     */
    #[Required('project_id')]
    public string $projectID;

    /**
     * Name a member gave the project. Null when there is no name to show: the project has no name, is private, is deleted, or cannot be resolved.
     */
    #[Required('project_name')]
    public ?string $projectName;

    /**
     * State of the project now, not on the requested day. `active` or `archived`, or null when the project is deleted or cannot be resolved. More values may be added.
     *
     * @var value-of<AnalyticsSessionProjectStatus>|null $projectStatus
     */
    #[Required('project_status', enum: AnalyticsSessionProjectStatus::class)]
    public ?string $projectStatus;

    /**
     * Product the project's usage bills under for its whole life, set when the project is created: `claude_code` or `chat_cowork_unified` (Chat and Cowork unified). Omitted when the product is not known. More values may be added. Not a `group_by[]` or `filter[]` dimension here.
     */
    #[Optional(nullable: true)]
    public ?string $product;

    /**
     * Tagged RBAC group identifier (`rbac_group_...`), matching the spend-limits API spelling. Present only when the request grouped by `rbac_group_id`.
     */
    #[Optional('rbac_group_id', nullable: true)]
    public ?string $rbacGroupID;

    /**
     * Resolved RBAC group display name, alongside `rbac_group_id` when name resolution is available. Null if the group has been deleted or its name could not be resolved; `rbac_group_id` remains the stable key.
     */
    #[Optional('rbac_group_name', nullable: true)]
    public ?string $rbacGroupName;

    /**
     * Tagged user identifier (e.g. `user_...`). Present only when the request grouped by `user_id`.
     */
    #[Optional('user_id', nullable: true)]
    public ?string $userID;

    /**
     * `new AnalyticsSessionProjectActivity()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AnalyticsSessionProjectActivity::with(
     *   attributedListPrice: ...,
     *   createdAt: ...,
     *   createdBy: ...,
     *   currency: ...,
     *   distinctSessionCount: ...,
     *   distinctUserCount: ...,
     *   estimatedOverageSpend: ...,
     *   messageCount: ...,
     *   projectID: ...,
     *   projectName: ...,
     *   projectStatus: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AnalyticsSessionProjectActivity())
     *   ->withAttributedListPrice(...)
     *   ->withCreatedAt(...)
     *   ->withCreatedBy(...)
     *   ->withCurrency(...)
     *   ->withDistinctSessionCount(...)
     *   ->withDistinctUserCount(...)
     *   ->withEstimatedOverageSpend(...)
     *   ->withMessageCount(...)
     *   ->withProjectID(...)
     *   ->withProjectName(...)
     *   ->withProjectStatus(...)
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
     * @param AnalyticsProjectCreatorActor|AnalyticsProjectCreatorActorShape|null $createdBy
     * @param AnalyticsSessionProjectStatus|value-of<AnalyticsSessionProjectStatus>|null $projectStatus
     */
    public static function with(
        ?string $attributedListPrice,
        ?\DateTimeInterface $createdAt,
        AnalyticsProjectCreatorActor|array|null $createdBy,
        ?string $currency,
        ?int $distinctSessionCount,
        int $distinctUserCount,
        ?string $estimatedOverageSpend,
        int $messageCount,
        string $projectID,
        ?string $projectName,
        AnalyticsSessionProjectStatus|string|null $projectStatus,
        ?string $product = null,
        ?string $rbacGroupID = null,
        ?string $rbacGroupName = null,
        ?string $userID = null,
    ): self {
        $self = new self;

        $self['attributedListPrice'] = $attributedListPrice;
        $self['createdAt'] = $createdAt;
        $self['createdBy'] = $createdBy;
        $self['currency'] = $currency;
        $self['distinctSessionCount'] = $distinctSessionCount;
        $self['distinctUserCount'] = $distinctUserCount;
        $self['estimatedOverageSpend'] = $estimatedOverageSpend;
        $self['messageCount'] = $messageCount;
        $self['projectID'] = $projectID;
        $self['projectName'] = $projectName;
        $self['projectStatus'] = $projectStatus;

        null !== $product && $self['product'] = $product;
        null !== $rbacGroupID && $self['rbacGroupID'] = $rbacGroupID;
        null !== $rbacGroupName && $self['rbacGroupName'] = $rbacGroupName;
        null !== $userID && $self['userID'] = $userID;

        return $self;
    }

    /**
     * List-price (rate-card) value of the requests sessions made in this project, as a decimal string in the minor unit of `currency`. Undiscounted, and it does not tie to billed spend. Null under the same conditions as `estimated_overage_spend`.
     */
    public function withAttributedListPrice(?string $attributedListPrice): self
    {
        $self = clone $this;
        $self['attributedListPrice'] = $attributedListPrice;

        return $self;
    }

    /**
     * Project creation timestamp in RFC 3339 format. Null if no creation was recorded.
     */
    public function withCreatedAt(?\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * User who created the project. Null if no creation was recorded, or if the creator's account no longer exists.
     *
     * @param AnalyticsProjectCreatorActor|AnalyticsProjectCreatorActorShape|null $createdBy
     */
    public function withCreatedBy(
        AnalyticsProjectCreatorActor|array|null $createdBy
    ): self {
        $self = clone $this;
        $self['createdBy'] = $createdBy;

        return $self;
    }

    /**
     * Currency for this row's monetary fields (`estimated_overage_spend` and `attributed_list_price`), as an uppercase ISO-4217 code. Always "USD" when either amount is populated; null whenever both amounts are null.
     */
    public function withCurrency(?string $currency): self
    {
        $self = clone $this;
        $self['currency'] = $currency;

        return $self;
    }

    /**
     * Number of sessions (the project chat or a thread) that made at least one request to Claude. A failed or cancelled request counts only if its list price is above zero. Null on aggregated rows where a distinct count cannot be computed.
     */
    public function withDistinctSessionCount(?int $distinctSessionCount): self
    {
        $self = clone $this;
        $self['distinctSessionCount'] = $distinctSessionCount;

        return $self;
    }

    /**
     * Number of distinct users with activity in the project on the requested day, or, in date-range mode, over the requested window — recomputed as an exact distinct count over the window's per-member daily rows, never a sum of per-day values. A user has activity if they sent a message, or if a session or routine they started made a request to Claude. A failed or cancelled request counts only if its list price is above zero.
     */
    public function withDistinctUserCount(int $distinctUserCount): self
    {
        $self = clone $this;
        $self['distinctUserCount'] = $distinctUserCount;

        return $self;
    }

    /**
     * Estimated overage spend attributed to this project, as a decimal string in the minor unit of `currency` (cents for USD): an allocation of each member's daily post-discount, pre-credit metered overage spend on each product these sessions billed under, across that member's projects, in proportion to the list price of the requests their sessions made in each. Usage outside a project is not represented. An estimate, not a billing number. Null when spend reporting is not enabled for this organization or spend data is temporarily unavailable. Date-range rollup mode returns the window's sum.
     */
    public function withEstimatedOverageSpend(
        ?string $estimatedOverageSpend
    ): self {
        $self = clone $this;
        $self['estimatedOverageSpend'] = $estimatedOverageSpend;

        return $self;
    }

    /**
     * Number of messages users sent in the project on the requested day
     */
    public function withMessageCount(int $messageCount): self
    {
        $self = clone $this;
        $self['messageCount'] = $messageCount;

        return $self;
    }

    /**
     * Tagged project identifier (e.g. `chan_...`)
     */
    public function withProjectID(string $projectID): self
    {
        $self = clone $this;
        $self['projectID'] = $projectID;

        return $self;
    }

    /**
     * Name a member gave the project. Null when there is no name to show: the project has no name, is private, is deleted, or cannot be resolved.
     */
    public function withProjectName(?string $projectName): self
    {
        $self = clone $this;
        $self['projectName'] = $projectName;

        return $self;
    }

    /**
     * State of the project now, not on the requested day. `active` or `archived`, or null when the project is deleted or cannot be resolved. More values may be added.
     *
     * @param AnalyticsSessionProjectStatus|value-of<AnalyticsSessionProjectStatus>|null $projectStatus
     */
    public function withProjectStatus(
        AnalyticsSessionProjectStatus|string|null $projectStatus
    ): self {
        $self = clone $this;
        $self['projectStatus'] = $projectStatus;

        return $self;
    }

    /**
     * Product the project's usage bills under for its whole life, set when the project is created: `claude_code` or `chat_cowork_unified` (Chat and Cowork unified). Omitted when the product is not known. More values may be added. Not a `group_by[]` or `filter[]` dimension here.
     */
    public function withProduct(?string $product): self
    {
        $self = clone $this;
        $self['product'] = $product;

        return $self;
    }

    /**
     * Tagged RBAC group identifier (`rbac_group_...`), matching the spend-limits API spelling. Present only when the request grouped by `rbac_group_id`.
     */
    public function withRBACGroupID(?string $rbacGroupID): self
    {
        $self = clone $this;
        $self['rbacGroupID'] = $rbacGroupID;

        return $self;
    }

    /**
     * Resolved RBAC group display name, alongside `rbac_group_id` when name resolution is available. Null if the group has been deleted or its name could not be resolved; `rbac_group_id` remains the stable key.
     */
    public function withRBACGroupName(?string $rbacGroupName): self
    {
        $self = clone $this;
        $self['rbacGroupName'] = $rbacGroupName;

        return $self;
    }

    /**
     * Tagged user identifier (e.g. `user_...`). Present only when the request grouped by `user_id`.
     */
    public function withUserID(?string $userID): self
    {
        $self = clone $this;
        $self['userID'] = $userID;

        return $self;
    }
}
