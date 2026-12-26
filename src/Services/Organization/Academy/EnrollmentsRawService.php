<?php

declare(strict_types=1);

namespace Anthropic\Services\Organization\Academy;

use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\APICall;
use Anthropic\Core\Util;
use Anthropic\Organization\Academy\Enrollments\AcademyEnrollment;
use Anthropic\Organization\Academy\Enrollments\EnrollmentListParams;
use Anthropic\Organization\Academy\Enrollments\EnrollmentListParams\Order;
use Anthropic\Organization\Academy\Enrollments\EnrollmentListParams\OrderBy;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Organization\Academy\EnrollmentsRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class EnrollmentsRawService implements EnrollmentsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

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
     * @param array{
     *   limit?: int,
     *   order?: Order|value-of<Order>,
     *   orderBy?: OrderBy|value-of<OrderBy>,
     *   page?: string|null,
     *   updatedAtGt?: \DateTimeInterface|null,
     *   updatedAtGte?: \DateTimeInterface|null,
     *   updatedAtLt?: \DateTimeInterface|null,
     *   updatedAtLte?: \DateTimeInterface|null,
     * }|EnrollmentListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<AcademyEnrollment>>
     *
     * @throws APIException
     */
    public function list(
        array|EnrollmentListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = EnrollmentListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/organizations/academy/enrollments',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'orderBy' => 'order_by',
                    'updatedAtGt' => 'updated_at[gt]',
                    'updatedAtGte' => 'updated_at[gte]',
                    'updatedAtLt' => 'updated_at[lt]',
                    'updatedAtLte' => 'updated_at[lte]',
                ],
            ),
            options: $options->withAPICall(
                new APICall(
                    name: 'anthropic.organization.academy.enrollments.list',
                    route: '/v1/organizations/academy/enrollments',
                    query: [
                        'limit',
                        'order',
                        'order_by',
                        'page',
                        'updated_at[gt]',
                        'updated_at[gte]',
                        'updated_at[lt]',
                        'updated_at[lte]',
                    ],
                ),
            ),
            convert: AcademyEnrollment::class,
            page: PageCursor::class,
        );
    }
}
