<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Organization\Academy;

use Anthropic\Core\Exceptions\APIException;
use Anthropic\Organization\Academy\Enrollments\AcademyEnrollment;
use Anthropic\Organization\Academy\Enrollments\EnrollmentListParams\Order;
use Anthropic\Organization\Academy\Enrollments\EnrollmentListParams\OrderBy;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface EnrollmentsContract
{
    /**
     * @api
     *
     * @param int $limit Number of items to return per page.
     *
     * Defaults to `20`. Ranges from `1` to `1000`.
     * @param Order|value-of<Order> $order Sort direction. Defaults to `desc`, newest first.
     * @param OrderBy|value-of<OrderBy> $orderBy Timestamp field to sort by. Defaults to `created_at`. Enrollments with the same timestamp are sorted by `id`.
     * @param string|null $page Optionally set to the `next_page` token from the previous response.
     * @param \DateTimeInterface|null $updatedAtGt Filter by `updated_at`, as an RFC 3339 timestamp. Set `order_by=updated_at` too. You can combine [gte], [gt], [lte] and [lt]. [gte] and [gt] also return enrollments updated slightly before the timestamp.
     * @param \DateTimeInterface|null $updatedAtGte Filter by `updated_at`, as an RFC 3339 timestamp. Set `order_by=updated_at` too. You can combine [gte], [gt], [lte] and [lt]. [gte] and [gt] also return enrollments updated slightly before the timestamp.
     * @param \DateTimeInterface|null $updatedAtLt Filter by `updated_at`, as an RFC 3339 timestamp. Set `order_by=updated_at` too. You can combine [gte], [gt], [lte] and [lt]. [gte] and [gt] also return enrollments updated slightly before the timestamp.
     * @param \DateTimeInterface|null $updatedAtLte Filter by `updated_at`, as an RFC 3339 timestamp. Set `order_by=updated_at` too. You can combine [gte], [gt], [lte] and [lt]. [gte] and [gt] also return enrollments updated slightly before the timestamp.
     * @param RequestOpts|null $requestOptions
     *
     * @return PageCursor<AcademyEnrollment>
     *
     * @throws APIException
     */
    public function list(
        ?int $limit = null,
        Order|string|null $order = null,
        OrderBy|string|null $orderBy = null,
        ?string $page = null,
        ?\DateTimeInterface $updatedAtGt = null,
        ?\DateTimeInterface $updatedAtGte = null,
        ?\DateTimeInterface $updatedAtLt = null,
        ?\DateTimeInterface $updatedAtLte = null,
        RequestOptions|array|null $requestOptions = null,
    ): PageCursor;
}
