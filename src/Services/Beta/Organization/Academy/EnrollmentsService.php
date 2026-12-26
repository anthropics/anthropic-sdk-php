<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization\Academy;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\Academy\Enrollments\BetaAcademyEnrollment;
use Anthropic\Beta\Organization\Academy\Enrollments\EnrollmentListParams\Order;
use Anthropic\Beta\Organization\Academy\Enrollments\EnrollmentListParams\OrderBy;
use Anthropic\Client;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Organization\Academy\EnrollmentsContract;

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
     * @param int $limit Query param: Number of items to return per page.
     *
     * Defaults to `20`. Ranges from `1` to `1000`.
     * @param Order|value-of<Order> $order Query param: Sort direction. Defaults to `desc`, newest first.
     * @param OrderBy|value-of<OrderBy> $orderBy Query param: Timestamp field to sort by. Defaults to `created_at`. Enrollments with the same timestamp are sorted by `id`.
     * @param string|null $page Query param: Optionally set to the `next_page` token from the previous response.
     * @param \DateTimeInterface|null $updatedAtGt Query param: Filter by `updated_at`, as an RFC 3339 timestamp. Set `order_by=updated_at` too. You can combine [gte], [gt], [lte] and [lt]. [gte] and [gt] also return enrollments updated slightly before the timestamp.
     * @param \DateTimeInterface|null $updatedAtGte Query param: Filter by `updated_at`, as an RFC 3339 timestamp. Set `order_by=updated_at` too. You can combine [gte], [gt], [lte] and [lt]. [gte] and [gt] also return enrollments updated slightly before the timestamp.
     * @param \DateTimeInterface|null $updatedAtLt Query param: Filter by `updated_at`, as an RFC 3339 timestamp. Set `order_by=updated_at` too. You can combine [gte], [gt], [lte] and [lt]. [gte] and [gt] also return enrollments updated slightly before the timestamp.
     * @param \DateTimeInterface|null $updatedAtLte Query param: Filter by `updated_at`, as an RFC 3339 timestamp. Set `order_by=updated_at` too. You can combine [gte], [gt], [lte] and [lt]. [gte] and [gt] also return enrollments updated slightly before the timestamp.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: Optional header to specify the beta version(s) you want to use.
     * @param RequestOpts|null $requestOptions
     *
     * @return PageCursor<BetaAcademyEnrollment>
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
        ?array $betas = null,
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
                'betas' => $betas,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
