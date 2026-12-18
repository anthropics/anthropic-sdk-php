<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Academy\Enrollments;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\Academy\Enrollments\EnrollmentListParams\Order;
use Anthropic\Beta\Organization\Academy\Enrollments\EnrollmentListParams\OrderBy;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * List the Academy Enrollments of the organization's members. Each one shows a member's progress in one Claude Academy course.
 *
 * The list includes only current members' enrollments that count toward the organization. An enrollment usually counts toward the organization that the member was signed in to when they enrolled. An enrollment can leave the list without notice, such as when a member leaves the organization or deletes their Claude Academy data.
 *
 * **Accepted credentials:** an Admin API key with the `read:academy` scope.
 *
 * This endpoint is available to Claude Enterprise organizations only. It is not available to Claude Platform (Claude Console) organizations, or to organizations with HIPAA readiness enabled.
 *
 * @see Anthropic\Services\Beta\Organization\Academy\EnrollmentsService::list()
 *
 * @phpstan-type EnrollmentListParamsShape = array{
 *   limit?: int|null,
 *   order?: null|Order|value-of<Order>,
 *   orderBy?: null|OrderBy|value-of<OrderBy>,
 *   page?: string|null,
 *   updatedAtGt?: \DateTimeInterface|null,
 *   updatedAtGte?: \DateTimeInterface|null,
 *   updatedAtLt?: \DateTimeInterface|null,
 *   updatedAtLte?: \DateTimeInterface|null,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class EnrollmentListParams implements BaseModel
{
    /** @use SdkModel<EnrollmentListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Number of items to return per page.
     *
     * Defaults to `20`. Ranges from `1` to `1000`.
     */
    #[Optional]
    public ?int $limit;

    /**
     * Sort direction. Defaults to `desc`, newest first.
     *
     * @var value-of<Order>|null $order
     */
    #[Optional(enum: Order::class)]
    public ?string $order;

    /**
     * Timestamp field to sort by. Defaults to `created_at`. Enrollments with the same timestamp are sorted by `id`.
     *
     * @var value-of<OrderBy>|null $orderBy
     */
    #[Optional(enum: OrderBy::class)]
    public ?string $orderBy;

    /**
     * Optionally set to the `next_page` token from the previous response.
     */
    #[Optional(nullable: true)]
    public ?string $page;

    /**
     * Filter by `updated_at`, as an RFC 3339 timestamp. Set `order_by=updated_at` too. You can combine [gte], [gt], [lte] and [lt]. [gte] and [gt] also return enrollments updated slightly before the timestamp.
     */
    #[Optional(nullable: true)]
    public ?\DateTimeInterface $updatedAtGt;

    /**
     * Filter by `updated_at`, as an RFC 3339 timestamp. Set `order_by=updated_at` too. You can combine [gte], [gt], [lte] and [lt]. [gte] and [gt] also return enrollments updated slightly before the timestamp.
     */
    #[Optional(nullable: true)]
    public ?\DateTimeInterface $updatedAtGte;

    /**
     * Filter by `updated_at`, as an RFC 3339 timestamp. Set `order_by=updated_at` too. You can combine [gte], [gt], [lte] and [lt]. [gte] and [gt] also return enrollments updated slightly before the timestamp.
     */
    #[Optional(nullable: true)]
    public ?\DateTimeInterface $updatedAtLt;

    /**
     * Filter by `updated_at`, as an RFC 3339 timestamp. Set `order_by=updated_at` too. You can combine [gte], [gt], [lte] and [lt]. [gte] and [gt] also return enrollments updated slightly before the timestamp.
     */
    #[Optional(nullable: true)]
    public ?\DateTimeInterface $updatedAtLte;

    /**
     * Optional header to specify the beta version(s) you want to use.
     *
     * @var list<string|value-of<AnthropicBeta>>|null $betas
     */
    #[Optional(list: AnthropicBeta::class)]
    public ?array $betas;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Order|value-of<Order>|null $order
     * @param OrderBy|value-of<OrderBy>|null $orderBy
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(
        ?int $limit = null,
        Order|string|null $order = null,
        OrderBy|string|null $orderBy = null,
        ?string $page = null,
        ?\DateTimeInterface $updatedAtGt = null,
        ?\DateTimeInterface $updatedAtGte = null,
        ?\DateTimeInterface $updatedAtLt = null,
        ?\DateTimeInterface $updatedAtLte = null,
        ?array $betas = null,
    ): self {
        $self = new self;

        null !== $limit && $self['limit'] = $limit;
        null !== $order && $self['order'] = $order;
        null !== $orderBy && $self['orderBy'] = $orderBy;
        null !== $page && $self['page'] = $page;
        null !== $updatedAtGt && $self['updatedAtGt'] = $updatedAtGt;
        null !== $updatedAtGte && $self['updatedAtGte'] = $updatedAtGte;
        null !== $updatedAtLt && $self['updatedAtLt'] = $updatedAtLt;
        null !== $updatedAtLte && $self['updatedAtLte'] = $updatedAtLte;
        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * Number of items to return per page.
     *
     * Defaults to `20`. Ranges from `1` to `1000`.
     */
    public function withLimit(int $limit): self
    {
        $self = clone $this;
        $self['limit'] = $limit;

        return $self;
    }

    /**
     * Sort direction. Defaults to `desc`, newest first.
     *
     * @param Order|value-of<Order> $order
     */
    public function withOrder(Order|string $order): self
    {
        $self = clone $this;
        $self['order'] = $order;

        return $self;
    }

    /**
     * Timestamp field to sort by. Defaults to `created_at`. Enrollments with the same timestamp are sorted by `id`.
     *
     * @param OrderBy|value-of<OrderBy> $orderBy
     */
    public function withOrderBy(OrderBy|string $orderBy): self
    {
        $self = clone $this;
        $self['orderBy'] = $orderBy;

        return $self;
    }

    /**
     * Optionally set to the `next_page` token from the previous response.
     */
    public function withPage(?string $page): self
    {
        $self = clone $this;
        $self['page'] = $page;

        return $self;
    }

    /**
     * Filter by `updated_at`, as an RFC 3339 timestamp. Set `order_by=updated_at` too. You can combine [gte], [gt], [lte] and [lt]. [gte] and [gt] also return enrollments updated slightly before the timestamp.
     */
    public function withUpdatedAtGt(?\DateTimeInterface $updatedAtGt): self
    {
        $self = clone $this;
        $self['updatedAtGt'] = $updatedAtGt;

        return $self;
    }

    /**
     * Filter by `updated_at`, as an RFC 3339 timestamp. Set `order_by=updated_at` too. You can combine [gte], [gt], [lte] and [lt]. [gte] and [gt] also return enrollments updated slightly before the timestamp.
     */
    public function withUpdatedAtGte(?\DateTimeInterface $updatedAtGte): self
    {
        $self = clone $this;
        $self['updatedAtGte'] = $updatedAtGte;

        return $self;
    }

    /**
     * Filter by `updated_at`, as an RFC 3339 timestamp. Set `order_by=updated_at` too. You can combine [gte], [gt], [lte] and [lt]. [gte] and [gt] also return enrollments updated slightly before the timestamp.
     */
    public function withUpdatedAtLt(?\DateTimeInterface $updatedAtLt): self
    {
        $self = clone $this;
        $self['updatedAtLt'] = $updatedAtLt;

        return $self;
    }

    /**
     * Filter by `updated_at`, as an RFC 3339 timestamp. Set `order_by=updated_at` too. You can combine [gte], [gt], [lte] and [lt]. [gte] and [gt] also return enrollments updated slightly before the timestamp.
     */
    public function withUpdatedAtLte(?\DateTimeInterface $updatedAtLte): self
    {
        $self = clone $this;
        $self['updatedAtLte'] = $updatedAtLte;

        return $self;
    }

    /**
     * Optional header to specify the beta version(s) you want to use.
     *
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas
     */
    public function withBetas(array $betas): self
    {
        $self = clone $this;
        $self['betas'] = $betas;

        return $self;
    }
}
