<?php

declare(strict_types=1);

namespace Anthropic\Services\Organization\Academy;

use Anthropic\Client;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Util;
use Anthropic\Organization\Academy\Enrollments\AcademyEnrollment;
use Anthropic\Organization\Academy\Enrollments\EnrollmentListParams\Order;
use Anthropic\Organization\Academy\Enrollments\EnrollmentListParams\OrderBy;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Organization\Academy\EnrollmentsContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class EnrollmentsService implements EnrollmentsContract
{
    /**
     * @api
     */
    public EnrollmentsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new EnrollmentsRawService($client);
    }

    /**
     * @api
     *
     * List the Academy Enrollments of the organization's members. Each one shows a member's progress in one Claude Academy course.
     *
     * The list includes only current members' enrollments that count toward the organization. An enrollment usually counts toward the organization that the member was signed in to when they enrolled. An enrollment can leave the list without notice, such as when a member leaves the organization or deletes their Claude Academy data.
     *
     * **Accepted credentials:** an Admin API key with the `read:academy` scope.
     *
     * This endpoint is available to Claude Enterprise organizations only. It is not available to Claude Platform (Claude Console) organizations, or to organizations with HIPAA readiness enabled.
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
    ): PageCursor {
        $params = Util::removeNulls(
            [
                'limit' => $limit,
                'order' => $order,
                'orderBy' => $orderBy,
                'page' => $page,
                'updatedAtGt' => $updatedAtGt,
                'updatedAtGte' => $updatedAtGte,
                'updatedAtLt' => $updatedAtLt,
                'updatedAtLte' => $updatedAtLte,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
