<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization\Analytics;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\Analytics\AnalyticsActorType;
use Anthropic\Beta\Organization\Analytics\AnalyticsClaudeTagCategory;
use Anthropic\Beta\Organization\Analytics\AnalyticsContextWindow;
use Anthropic\Beta\Organization\Analytics\AnalyticsInferenceGeoFilter;
use Anthropic\Beta\Organization\Analytics\AnalyticsServiceTier;
use Anthropic\Beta\Organization\Analytics\AnalyticsSpeed;
use Anthropic\Beta\Organization\Analytics\AnalyticsTimeBucketWidth;
use Anthropic\Beta\Organization\Analytics\AnalyticsUsageCostProductFilter;
use Anthropic\Beta\Organization\Analytics\AnalyticsUsageCostSortOrder;
use Anthropic\Beta\Organization\Analytics\Cost\BetaAnalyticsCostGroupBy;
use Anthropic\Beta\Organization\Analytics\Cost\BetaAnalyticsCostItem;
use Anthropic\Beta\Organization\Analytics\Cost\BetaAnalyticsCostOrderBy;
use Anthropic\Beta\Organization\Analytics\Cost\CostListParams\Tags;
use Anthropic\Client;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Util;
use Anthropic\ReportPageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Organization\Analytics\CostContract;

/**
 * @phpstan-import-type TagsShape from \Anthropic\Beta\Organization\Analytics\Cost\CostListParams\Tags
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class CostService implements CostContract
{
    /**
     * @api
     */
    public CostRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new CostRawService($client);
    }

    /**
     * @api
     *
     * Get cost in USD across a date range, broken out by dimension.
     *
     * Returns one row per combination of the requested `group_by[]`
     * dimensions (and time bucket, when `time_bucket_width` is set) that has
     * cost in the range, ranked by spend or ordered by time bucket; every
     * combination is returned across pages. With no `group_by[]` and no
     * `time_bucket_width`, a single row aggregates the whole range. Includes
     * all cost, whether or not it is attributable to a seat user. Requires an
     * API key with the `read:analytics` scope, or an Admin API key. This
     * endpoint is in beta and is not available to organizations with HIPAA
     * readiness enabled: their API requests return a 400 error. A parent
     * organization's report across its child organizations leaves out the child
     * organizations that have HIPAA readiness enabled. If the parent has child
     * organizations and all of them have HIPAA readiness enabled, the request
     * returns a 400 error.
     *
     * @param \DateTimeInterface $startingAt Query param: Start of range, inclusive. RFC 3339 tz-aware. Must be no earlier than 2026-01-01T00:00:00Z and, on the first page, on a UTC day no more than 456 days before the current UTC day.
     * @param list<string>|null $actorIDs Query param: Filter to usage attributed to specific identities, by tagged ID: a `user_...`, `svac_...` (service account), or `apikey_...` ID. An `apikey_` entry matches only usage attributed to the key itself, not usage on that key attributed to a user or service account (use `api_key_ids[]` for every request a key authenticated). Federated identities have no tagged ID; select them with `actor_types[]`. Use `group_by[]=actor` to break out per-identity values.
     * @param list<AnalyticsActorType|value-of<AnalyticsActorType>>|null $actorTypes Query param: Filter to usage attributed to specific kinds of identity. Use `group_by[]=actor_type` to break out per-kind values.
     * @param list<string>|null $agentIDs Query param: Filter to usage incurred by sessions of specific Claude Managed Agents agents. Use `group_by[]=agent_id` to break out per-agent values.
     * @param list<string>|null $apiKeyIDs Query param: Filter to usage authenticated by specific API keys, by tagged API key ID (`apikey_...`), whichever identity the usage is attributed to. Include an empty entry (`api_key_ids[]=`) to also match usage that no API key authenticated. Use `group_by[]=api_key_id` to break out per-key values; usage without a key has a null `api_key_id`.
     * @param list<string>|null $claudeProjectIDs Query param: Filter to usage in specific claude.ai Projects, by Project ID (for example `claude_proj_...` or `chan_...`), matched exactly. Usage outside a Project never matches. Use `group_by[]=claude_project_id` to break out per-Project values.
     * @param list<AnalyticsClaudeTagCategory|value-of<AnalyticsClaudeTagCategory>>|null $claudeTagCategories Query param: Filter to Claude Tag (Claude in Slack) usage in specific spend categories. Usage with no category never matches. Use `group_by[]=claude_tag_category` to break out per-category values.
     * @param list<string>|null $claudeTagUserIDs Query param: Filter to Claude Tag (Claude in Slack) usage attributed to specific Slack users, by Slack user ID (for example `U0123ABCDEF`), not claude.ai user ID. Usage that is not Claude Tag, and Claude Tag usage not attributed to a single user, never matches. Use `group_by[]=claude_tag_user_id` to break out per-user values.
     * @param list<AnalyticsContextWindow|value-of<AnalyticsContextWindow>>|null $contextWindows Query param: Filter to specific context-window pricing tiers. Use `group_by[]=context_window` to break out per-tier values.
     * @param list<string>|null $deploymentIDs Query param: Filter to usage incurred by Claude Managed Agents sessions that specific deployments started. Use `group_by[]=deployment_id` to break out per-deployment values.
     * @param \DateTimeInterface|null $endingAt Query param: End of range, exclusive. Required when `time_bucket_width` is set. Without `time_bucket_width`, defaults to the earlier of now and `starting_at` + 31 days. The range may span at most 31 days. With `claude_project_id` or a tag in `group_by[]`, the limit can be lower and `ending_at` can be required: see the `claude_project_id` row field and `group_by[]`. A `starting_at` or `ending_at` in the last second of a minute, such as 23:59:59, counts as the start of the next minute.
     * @param list<string>|null $environmentIDs Query param: Filter to usage incurred by Claude Managed Agents sessions that ran in specific environments. Use `group_by[]=environment_id` to break out per-environment values.
     * @param bool $excludeDeletedUsers Query param: If true, omit rows whose `actor` is a `user_actor` with `deleted: true`. Requires `group_by[]=actor`. Rows for other actor types, and rows whose `actor` is null, are always kept. A page may contain fewer than `limit` rows; use `has_more` and `next_page` to paginate as usual.
     * @param list<string|BetaAnalyticsCostGroupBy|value-of<BetaAnalyticsCostGroupBy>>|null $groupBy Query param: Dimensions to break cost out by (at most 5, not counting `cost_type` and `token_type`): one row per combination of their values with cost in the range (and per time bucket, when `time_bucket_width` is set), every combination returned across pages rather than a capped top set. `cost_type` and `token_type` do not count toward `limit`: `cost_type` returns one row per cost component (tokens, web search, code execution, and `session_usage`, Claude Managed Agents session time); `token_type` returns one row per token type, each with `cost_type: "tokens"`; combining both returns the per-token-type rows plus the web-search, code-execution and session-usage rows. When omitted, a single row aggregates the whole range. Also takes up to 5 claude.ai Project tags, as `tags.claude_project[<key>]`, such as `tags.claude_project[cost_code]`; these don't count toward the 5 dimensions. `tags.claude_apps[<key>]` tags work the same way, and the two kinds share the limit of 5. A `tags.claude_apps[<key>]` tag shows the chat or session's value for usage with no `claude_project_id`, and otherwise the Project's value. If the Project has no value for the key, it's null. A value set on a chat or session while it's in that Project may or may not count. With `time_bucket_width` "1h" or "1m", `group_by[]` takes only 1 tag. Grouping by a tag has the date-range limits given on the `claude_project_id` row field, and cannot be combined with `group_by[]=rbac_group_id` or the `rbac_group_ids[]` filter. For those date-range limits, one `tags.claude_apps[<key>]` key counts as grouping by Project. Beside `claude_project_id`, it needs daily buckets or none. Beside a Project tag or another `tags.claude_apps[<key>]` key, it counts as another dimension for those limits, though not toward the 5 dimensions. For a parent organization's API key, or where the organization can't use these tags, a request that groups by one gets a 400.
     * @param list<AnalyticsInferenceGeoFilter|value-of<AnalyticsInferenceGeoFilter>>|null $inferenceGeos Query param: Filter to specific inference regions. `not_available` matches rows where the region is unset. Use `group_by[]=inference_geo` to break out per-region values.
     * @param int $limit Query param: Number of rows per page (1-1000, default 20). `cost_type`/`token_type` fan-out rows (cost endpoint only) do not count toward this limit, so `data` can exceed it.
     * @param list<string>|null $models Query param: Models to include. Defaults to all models. Use `group_by[]=model` to break out per-model values.
     * @param AnalyticsUsageCostSortOrder|value-of<AnalyticsUsageCostSortOrder> $order Query param: Sort direction of the `order_by` metric, or of the time buckets when `order_by` is `time` and `time_bucket_width` is set. Defaults to `desc`.
     * @param BetaAnalyticsCostOrderBy|value-of<BetaAnalyticsCostOrderBy> $orderBy Query param: Row order. A metric ranks rows by that metric in the `order` direction. `time` orders rows by time bucket in the `order` direction (newest first by default) and, within a bucket, by `amount`, highest first. `time` takes effect only with `time_bucket_width`; without it, `time` is the same as `amount`. Defaults to `amount`.
     * @param list<string>|null $organizationIDs Query param: Filter a parent organization's report to specific child organizations, by organization UUID or `org_` ID; an ID that is not one of its child organizations matches nothing. The report leaves out child organizations with HIPAA readiness enabled, and naming one returns a 400 error. Requires an API key created at the parent organization level. Use `group_by[]=organization_id` to break out per-organization values.
     * @param string|null $page Query param: Opaque cursor from a previous response's `next_page` field.
     * @param list<AnalyticsUsageCostProductFilter|value-of<AnalyticsUsageCostProductFilter>>|null $products Query param: Product surfaces to include. Defaults to all products.
     * @param list<string>|null $rbacGroupIDs Query param: Filter to usage attributed to specific RBAC groups. Accepts tagged RBAC group IDs (`rbac_group_...`) or bare group UUIDs. A row matches when the user belonged to any of the listed groups on the (UTC) day the usage occurred; usage with no group attribution never matches.
     * @param list<AnalyticsServiceTier|value-of<AnalyticsServiceTier>>|null $serviceTiers Query param: Filter to specific service tiers. Use `group_by[]=service_tier` to break out per-tier values.
     * @param list<string>|null $sessionIDs Query param: Filter to usage incurred by specific Claude Managed Agents sessions, by tagged session ID (`sesn_...`). Use `group_by[]=session_id` to break out per-session values.
     * @param list<string>|null $slackChannelIDs Query param: Filter to usage originating from specific Slack channels. Use `group_by[]=slack_channel_id` to break out per-channel values.
     * @param list<AnalyticsSpeed|value-of<AnalyticsSpeed>>|null $speeds Query param: Filter to fast or standard inference mode. Use `group_by[]=speed` to break out per-mode values.
     * @param Tags|TagsShape $tags Query param: Filters by tag value. `tags[claude_project][cost_code][]=CC4410` matches the tags of the claude.ai Project the usage ran in. `tags[claude_apps][cost_code][]=CC4410` matches the value that `tags.claude_apps[cost_code]` shows in `group_by[]`. Values for one key combine with OR, and different keys combine with AND. An empty value matches usage with no value for that key. A request may hold at most 20 values across all keys. A filter's keys and values are part of the URL, so they can appear in request logs. For a parent organization's API key, or where the organization can't use these tags, a request with this filter gets a 400.
     * @param AnalyticsTimeBucketWidth|value-of<AnalyticsTimeBucketWidth>|null $timeBucketWidth Query param: Time-bucket granularity. When set, rows are returned per time bucket (one per bucket and dimension combination with usage) and each row's `starting_at` and `ending_at` are that bucket's bounds; the time bucket counts toward `limit`. `ending_at` is required when `time_bucket_width` is set, and with `time_bucket_width="1m"` the range may span at most 24 hours, or 6 hours when `group_by[]` has `claude_project_id` or a tag. When omitted, each row aggregates the requested range with `starting_at` and `ending_at` each rounded down to the hour.
     * @param list<string>|null $userProfileIDs Query param: Filter to usage attributed to specific user profiles, by tagged user profile ID (`uprof_...`). Use `group_by[]=user_profile_id` to break out per-profile values.
     * @param list<string>|null $workspaceIDs Query param: Filter to usage in specific workspaces, by tagged workspace ID (`wrkspc_...`). Use `group_by[]=workspace_id` to break out per-workspace values.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `analytics-usage-cost-2026-08-24` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @return ReportPageCursor<BetaAnalyticsCostItem>
     *
     * @throws APIException
     */
    public function list(
        \DateTimeInterface $startingAt,
        ?array $actorIDs = null,
        ?array $actorTypes = null,
        ?array $agentIDs = null,
        ?array $apiKeyIDs = null,
        ?array $claudeProjectIDs = null,
        ?array $claudeTagCategories = null,
        ?array $claudeTagUserIDs = null,
        ?array $contextWindows = null,
        ?array $deploymentIDs = null,
        ?\DateTimeInterface $endingAt = null,
        ?array $environmentIDs = null,
        ?bool $excludeDeletedUsers = null,
        ?array $groupBy = null,
        ?array $inferenceGeos = null,
        ?int $limit = null,
        ?array $models = null,
        AnalyticsUsageCostSortOrder|string|null $order = null,
        BetaAnalyticsCostOrderBy|string|null $orderBy = null,
        ?array $organizationIDs = null,
        ?string $page = null,
        ?array $products = null,
        ?array $rbacGroupIDs = null,
        ?array $serviceTiers = null,
        ?array $sessionIDs = null,
        ?array $slackChannelIDs = null,
        ?array $speeds = null,
        Tags|array|null $tags = null,
        AnalyticsTimeBucketWidth|string|null $timeBucketWidth = null,
        ?array $userProfileIDs = null,
        ?array $workspaceIDs = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): ReportPageCursor {
        $params = Util::removeNulls(
            [
                'startingAt' => $startingAt,
                'actorIDs' => $actorIDs,
                'actorTypes' => $actorTypes,
                'agentIDs' => $agentIDs,
                'apiKeyIDs' => $apiKeyIDs,
                'claudeProjectIDs' => $claudeProjectIDs,
                'claudeTagCategories' => $claudeTagCategories,
                'claudeTagUserIDs' => $claudeTagUserIDs,
                'contextWindows' => $contextWindows,
                'deploymentIDs' => $deploymentIDs,
                'endingAt' => $endingAt,
                'environmentIDs' => $environmentIDs,
                'excludeDeletedUsers' => $excludeDeletedUsers,
                'groupBy' => $groupBy,
                'inferenceGeos' => $inferenceGeos,
                'limit' => $limit,
                'models' => $models,
                'order' => $order,
                'orderBy' => $orderBy,
                'organizationIDs' => $organizationIDs,
                'page' => $page,
                'products' => $products,
                'rbacGroupIDs' => $rbacGroupIDs,
                'serviceTiers' => $serviceTiers,
                'sessionIDs' => $sessionIDs,
                'slackChannelIDs' => $slackChannelIDs,
                'speeds' => $speeds,
                'tags' => $tags,
                'timeBucketWidth' => $timeBucketWidth,
                'userProfileIDs' => $userProfileIDs,
                'workspaceIDs' => $workspaceIDs,
                'betas' => $betas,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
