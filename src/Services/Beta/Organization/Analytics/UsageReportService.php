<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization\Analytics;

use Anthropic\Beta\Organization\Analytics\AnalyticsClaudeTagCategory;
use Anthropic\Beta\Organization\Analytics\AnalyticsContextWindow;
use Anthropic\Beta\Organization\Analytics\AnalyticsInferenceGeoFilter;
use Anthropic\Beta\Organization\Analytics\AnalyticsProductFilter;
use Anthropic\Beta\Organization\Analytics\AnalyticsUsageReportTimeBucket;
use Anthropic\Beta\Organization\Analytics\UsageReport\UsageReportListParams\BucketWidth;
use Anthropic\Beta\Organization\Analytics\UsageReport\UsageReportListParams\GroupBy;
use Anthropic\Beta\Organization\Analytics\UsageReport\UsageReportListParams\Speed;
use Anthropic\Client;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Util;
use Anthropic\ReportPageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Organization\Analytics\UsageReportContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class UsageReportService implements UsageReportContract
{
    /**
     * @api
     */
    public UsageReportRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new UsageReportRawService($client);
    }

    /**
     * @api
     *
     * [Legacy] Get token usage over time across a date range.
     *
     * Returns token usage bucketed by minute, hour, or day, optionally broken down by one or more `group_by[]` dimensions, such as product or model. Available to organizations on a Claude Enterprise plan. Requires an API key with the `read:analytics` scope.
     *
     * This endpoint is one of the legacy Claude Enterprise usage and cost reports. For new integrations, use [`GET /v1/organizations/analytics/usage`](/docs/en/api/beta/organization/analytics/usage/list) in the Usage and Cost Analytics API instead. To move an existing integration, see [Migrate from the Claude Enterprise usage and cost reports](/docs/en/manage-claude/usage-cost-analytics-api#migrate-from-enterprise-analytics-reports).
     *
     * @param \DateTimeInterface $startingAt Start of range, inclusive. RFC 3339 tz-aware. Must be no earlier than 2026-01-01T00:00:00Z and, on the first page, on a UTC day no more than 456 days before the current UTC day.
     * @param BucketWidth|value-of<BucketWidth> $bucketWidth Time bucket granularity.
     * @param list<AnalyticsClaudeTagCategory|value-of<AnalyticsClaudeTagCategory>>|null $claudeTagCategories Filter to Claude Tag (Claude in Slack) usage in specific spend categories. Usage with no category never matches. Use `group_by[]=claude_tag_category` to break out per-category values.
     * @param list<string>|null $claudeTagUserIDs Filter to Claude Tag (Claude in Slack) usage attributed to specific Slack users, by Slack user ID (for example `U0123ABCDEF`), not claude.ai user ID. Usage that is not Claude Tag, and Claude Tag usage not attributed to a single user, never matches. Use `group_by[]=claude_tag_user_id` to break out per-user values.
     * @param list<AnalyticsContextWindow|value-of<AnalyticsContextWindow>>|null $contextWindows Filter to specific context-window pricing tiers. Use `group_by[]=context_window` to break out per-tier values.
     * @param \DateTimeInterface|null $endingAt End of range, exclusive. When omitted, defaults to the earlier of now and `starting_at` + 31 days. The range may span at most 31 days. A `starting_at` or `ending_at` in the last second of a minute, such as 23:59:59, counts as the start of the next minute.
     * @param list<GroupBy|value-of<GroupBy>>|null $groupBy Dimensions to break each time bucket out by. Defaults to no grouping (one total per bucket). Each bucket reports at most its top 100 groups; a group beyond that cap has no row in that bucket (there is no remainder row), so grouped buckets are not exhaustive when a dimension has more than 100 distinct values.
     * @param list<AnalyticsInferenceGeoFilter|value-of<AnalyticsInferenceGeoFilter>>|null $inferenceGeos Filter to specific inference regions. `not_available` matches rows where the region is unset. Use `group_by[]=inference_geo` to break out per-region values.
     * @param int|null $limit Maximum number of time buckets per page. Defaults and caps vary by `bucket_width` (`1d`: default 7, max 31; `1h`: default 24, max 168; `1m`: default 60, max 256).
     * @param list<string>|null $models Models to include. Defaults to all models. Use `group_by[]=model` to break out per-model values.
     * @param string|null $page Opaque cursor from a previous response's `next_page` field.
     * @param list<AnalyticsProductFilter|value-of<AnalyticsProductFilter>>|null $products Product surfaces to include. Defaults to all products. Use `group_by[]=product` to break out per-product values.
     * @param list<string>|null $rbacGroupIDs Filter to usage attributed to specific RBAC groups. Accepts tagged RBAC group IDs (`rbac_group_...`) or bare group UUIDs. A row matches when the user belonged to any of the listed groups on the (UTC) day the usage occurred; usage with no group attribution never matches.
     * @param list<string>|null $slackChannelIDs Filter to usage originating from specific Slack channels. Use `group_by[]=slack_channel_id` to break out per-channel values.
     * @param list<Speed|value-of<Speed>>|null $speeds Filter to fast or standard inference mode. Use `group_by[]=speed` to break out per-mode values.
     * @param list<string>|null $userIDs Filter to specific users by tagged user ID.
     * @param RequestOpts|null $requestOptions
     *
     * @return ReportPageCursor<AnalyticsUsageReportTimeBucket>
     *
     * @throws APIException
     */
    public function list(
        \DateTimeInterface $startingAt,
        BucketWidth|string|null $bucketWidth = null,
        ?array $claudeTagCategories = null,
        ?array $claudeTagUserIDs = null,
        ?array $contextWindows = null,
        ?\DateTimeInterface $endingAt = null,
        ?array $groupBy = null,
        ?array $inferenceGeos = null,
        ?int $limit = null,
        ?array $models = null,
        ?string $page = null,
        ?array $products = null,
        ?array $rbacGroupIDs = null,
        ?array $slackChannelIDs = null,
        ?array $speeds = null,
        ?array $userIDs = null,
        RequestOptions|array|null $requestOptions = null,
    ): ReportPageCursor {
        $params = Util::removeNulls(
            [
                'startingAt' => $startingAt,
                'bucketWidth' => $bucketWidth,
                'claudeTagCategories' => $claudeTagCategories,
                'claudeTagUserIDs' => $claudeTagUserIDs,
                'contextWindows' => $contextWindows,
                'endingAt' => $endingAt,
                'groupBy' => $groupBy,
                'inferenceGeos' => $inferenceGeos,
                'limit' => $limit,
                'models' => $models,
                'page' => $page,
                'products' => $products,
                'rbacGroupIDs' => $rbacGroupIDs,
                'slackChannelIDs' => $slackChannelIDs,
                'speeds' => $speeds,
                'userIDs' => $userIDs,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
