<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization\Analytics;

use Anthropic\Beta\Organization\Analytics\AnalyticsOrder;
use Anthropic\Beta\Organization\Analytics\AnalyticsSessionProjectActivity;
use Anthropic\Beta\Organization\Analytics\AnalyticsSessionProjectGroupBy;
use Anthropic\Beta\Organization\Analytics\Projects\ProjectListParams;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\ApiCallInfo;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Organization\Analytics\ProjectsRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class ProjectsRawService implements ProjectsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Get per-project activity for a given day, with cursor-based pagination.
     *
     * Returns activity metrics for each project in the new projects experience,
     * sorted by project ID. Classic projects are reported by
     * `/apps/chat/projects` instead. Use `group_by[]` to break projects out per
     * member or per RBAC group, and `filter[]` to scope results; the parameter
     * descriptions list the supported dimensions. Available to organizations on
     * a Claude Enterprise plan that have these projects turned on; other
     * organizations get a 404. Requires an API key with the `read:analytics`
     * scope.
     *
     * @param array{
     *   date?: string|null,
     *   endingDate?: string|null,
     *   filter?: list<string>|null,
     *   groupBy?: list<AnalyticsSessionProjectGroupBy|value-of<AnalyticsSessionProjectGroupBy>>|null,
     *   limit?: int|null,
     *   order?: AnalyticsOrder|value-of<AnalyticsOrder>|null,
     *   orderBy?: string|null,
     *   page?: string|null,
     *   startingDate?: string|null,
     * }|ProjectListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<AnalyticsSessionProjectActivity>>
     *
     * @throws APIException
     */
    public function list(
        array|ProjectListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ProjectListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/organizations/analytics/projects',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'endingDate' => 'ending_date',
                    'groupBy' => 'group_by',
                    'orderBy' => 'order_by',
                    'startingDate' => 'starting_date',
                ],
            ),
            options: $options->withQualifiers([
                'beta' => 'true',
            ])->withApiCall(new ApiCallInfo(
                name: 'anthropic.organization.analytics.projects.list',
                route: '/v1/organizations/analytics/projects',
                query: [
                    'date',
                    'ending_date',
                    'filter',
                    'group_by',
                    'limit',
                    'order',
                    'order_by',
                    'page',
                    'starting_date',
                ],
            )),
            convert: AnalyticsSessionProjectActivity::class,
            page: PageCursor::class,
        );
    }
}
