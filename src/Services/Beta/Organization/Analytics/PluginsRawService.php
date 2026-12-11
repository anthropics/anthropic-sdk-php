<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization\Analytics;

use Anthropic\Beta\Organization\Analytics\AnalyticsOrder;
use Anthropic\Beta\Organization\Analytics\AnalyticsPluginActivity;
use Anthropic\Beta\Organization\Analytics\AnalyticsPluginGroupBy;
use Anthropic\Beta\Organization\Analytics\Plugins\PluginListParams;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\ApiCallInfo;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Organization\Analytics\PluginsRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class PluginsRawService implements PluginsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Get per-plugin install + invocation usage for a given day, with pagination.
     *
     * Returns plugin usage metrics for the organization across Claude Code,
     * Cowork, and Chat and Cowork unified (Cowork's features inside claude.ai
     * chat), sorted by plugin name. The `plugin_name` value `third-party` is an
     * aggregate bucket, not a plugin: it collects plugin activity, from any
     * surface, for which the reporting client did not provide a plugin name — so
     * an organization's own plugins can contribute both to their own named rows
     * and to this bucket.
     *
     * The `plugin_name` value `anthropic-skills` is usually not a plugin that
     * members installed. It collects use of skills that the Claude desktop app
     * adds to some of the Cowork and Claude Code sessions it runs, such as
     * Anthropic's built-in skills and skills enabled on a member's account.
     * Skills used in chat or in cloud sessions almost never add to this row. So
     * it can fall even when skill use does not, for example when work moves to
     * chat or cloud sessions after Chat and Cowork unified is turned on.
     *
     * Skill use recorded without any plugin is in no `/plugins` row.
     * `third-party` does not collect it, because that row is for plugins whose
     * name was not provided. Outside those desktop sessions, this can include
     * skills enabled on a member's account. Use `/skills` to track skill use.
     *
     * Use `group_by[]` to break usage out per member, per RBAC group, or per
     * product surface, and `filter[]` to scope results; the parameter
     * descriptions list the supported dimensions. Requires an API key with the
     * `read:analytics` scope. `starting_date` / `ending_date` select
     * range-rollup mode like `/skills`.
     *
     * @param array{
     *   date?: string|null,
     *   endingDate?: string|null,
     *   filter?: list<string>|null,
     *   groupBy?: list<AnalyticsPluginGroupBy|value-of<AnalyticsPluginGroupBy>>|null,
     *   limit?: int|null,
     *   order?: AnalyticsOrder|value-of<AnalyticsOrder>|null,
     *   orderBy?: string|null,
     *   page?: string|null,
     *   startingDate?: string|null,
     * }|PluginListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<AnalyticsPluginActivity>>
     *
     * @throws APIException
     */
    public function list(
        array|PluginListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = PluginListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/organizations/analytics/plugins',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'endingDate' => 'ending_date',
                    'groupBy' => 'group_by',
                    'orderBy' => 'order_by',
                    'startingDate' => 'starting_date',
                ],
            ),
            options: $options->withQualifiers(['beta' => 'true'])->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.organization.analytics.plugins.list',
                    route: '/v1/organizations/analytics/plugins',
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
                    contentQuery: ['filter'],
                ),
            ),
            convert: AnalyticsPluginActivity::class,
            page: PageCursor::class,
        );
    }
}
