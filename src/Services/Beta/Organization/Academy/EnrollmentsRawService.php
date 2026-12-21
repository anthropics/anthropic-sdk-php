<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization\Academy;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\Academy\Enrollments\BetaAcademyEnrollment;
use Anthropic\Beta\Organization\Academy\Enrollments\EnrollmentListParams;
use Anthropic\Beta\Organization\Academy\Enrollments\EnrollmentListParams\Order;
use Anthropic\Beta\Organization\Academy\Enrollments\EnrollmentListParams\OrderBy;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\APICall;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Organization\Academy\EnrollmentsRawContract;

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
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|EnrollmentListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<BetaAcademyEnrollment>>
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
        $query_params = array_flip(
            [
                'limit',
                'order',
                'orderBy',
                'page',
                'updatedAtGt',
                'updatedAtGte',
                'updatedAtLt',
                'updatedAtLte',
            ],
        );

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/organizations/academy/enrollments',
            query: Util::array_transform_keys(
                array_intersect_key($parsed, $query_params),
                [
                    'orderBy' => 'order_by',
                    'updatedAtGt' => 'updated_at[gt]',
                    'updatedAtGte' => 'updated_at[gte]',
                    'updatedAtLt' => 'updated_at[lt]',
                    'updatedAtLte' => 'updated_at[lte]',
                ],
            ),
            headers: Util::array_transform_keys(
                $header_params,
                ['betas' => 'anthropic-beta'],
            ),
            options: $options->withQualifiers(['beta' => 'true'])->withAPICall(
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
            convert: BetaAcademyEnrollment::class,
            page: PageCursor::class,
        );
    }
}
