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
use Anthropic\Beta\Organization\Analytics\Usage\BetaAnalyticsUsageGroupBy;
use Anthropic\Beta\Organization\Analytics\Usage\BetaAnalyticsUsageItem;
use Anthropic\Beta\Organization\Analytics\Usage\BetaAnalyticsUsageOrderBy;
use Anthropic\Beta\Organization\Analytics\Usage\UsageListParams;
use Anthropic\Beta\Organization\Analytics\Usage\UsageListParams\Tags;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\ApiCallInfo;
use Anthropic\Core\Util;
use Anthropic\ReportPageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Organization\Analytics\UsageRawContract;

/**
 * @phpstan-import-type TagsShape from \Anthropic\Beta\Organization\Analytics\Usage\UsageListParams\Tags
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class UsageRawService implements UsageRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Get token usage across a date range, broken out by dimension.
     *
     * Returns one row per combination of the requested `group_by[]`
     * dimensions (and time bucket, when `time_bucket_width` is set) that has
     * usage in the range, ranked by the `order_by` metric or ordered by time
     * bucket; every combination is returned across pages. With no `group_by[]`
     * and no `time_bucket_width`, a single row aggregates the whole range.
     * Includes all usage, whether or not it is attributable to a seat user.
     * Requires an API key with the `read:analytics` scope, or an Admin API key.
     * This endpoint is in beta and is not available to organizations with HIPAA
     * readiness enabled: their API requests return a 400 error. A parent
     * organization's report across its child organizations leaves out the child
     * organizations that have HIPAA readiness enabled. If the parent has child
     * organizations and all of them have HIPAA readiness enabled, the request
     * returns a 400 error.
     *
     * @param array{
     *   startingAt: \DateTimeInterface,
     *   actorIDs?: list<string>|null,
     *   actorTypes?: list<AnalyticsActorType|value-of<AnalyticsActorType>>|null,
     *   agentIDs?: list<string>|null,
     *   apiKeyIDs?: list<string>|null,
     *   claudeProjectIDs?: list<string>|null,
     *   claudeTagCategories?: list<AnalyticsClaudeTagCategory|value-of<AnalyticsClaudeTagCategory>>|null,
     *   claudeTagUserIDs?: list<string>|null,
     *   contextWindows?: list<AnalyticsContextWindow|value-of<AnalyticsContextWindow>>|null,
     *   deploymentIDs?: list<string>|null,
     *   endingAt?: \DateTimeInterface|null,
     *   environmentIDs?: list<string>|null,
     *   excludeDeletedUsers?: bool,
     *   groupBy?: list<string|BetaAnalyticsUsageGroupBy|value-of<BetaAnalyticsUsageGroupBy>>|null,
     *   inferenceGeos?: list<AnalyticsInferenceGeoFilter|value-of<AnalyticsInferenceGeoFilter>>|null,
     *   limit?: int,
     *   models?: list<string>|null,
     *   order?: AnalyticsUsageCostSortOrder|value-of<AnalyticsUsageCostSortOrder>,
     *   orderBy?: BetaAnalyticsUsageOrderBy|value-of<BetaAnalyticsUsageOrderBy>,
     *   organizationIDs?: list<string>|null,
     *   page?: string|null,
     *   products?: list<AnalyticsUsageCostProductFilter|value-of<AnalyticsUsageCostProductFilter>>|null,
     *   rbacGroupIDs?: list<string>|null,
     *   serviceTiers?: list<AnalyticsServiceTier|value-of<AnalyticsServiceTier>>|null,
     *   sessionIDs?: list<string>|null,
     *   slackChannelIDs?: list<string>|null,
     *   speeds?: list<AnalyticsSpeed|value-of<AnalyticsSpeed>>|null,
     *   tags?: Tags|TagsShape,
     *   timeBucketWidth?: AnalyticsTimeBucketWidth|value-of<AnalyticsTimeBucketWidth>|null,
     *   userProfileIDs?: list<string>|null,
     *   workspaceIDs?: list<string>|null,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|UsageListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ReportPageCursor<BetaAnalyticsUsageItem>>
     *
     * @throws APIException
     */
    public function list(
        array|UsageListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = UsageListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(
            [
                'startingAt',
                'actorIDs',
                'actorTypes',
                'agentIDs',
                'apiKeyIDs',
                'claudeProjectIDs',
                'claudeTagCategories',
                'claudeTagUserIDs',
                'contextWindows',
                'deploymentIDs',
                'endingAt',
                'environmentIDs',
                'excludeDeletedUsers',
                'groupBy',
                'inferenceGeos',
                'limit',
                'models',
                'order',
                'orderBy',
                'organizationIDs',
                'page',
                'products',
                'rbacGroupIDs',
                'serviceTiers',
                'sessionIDs',
                'slackChannelIDs',
                'speeds',
                'tags',
                'timeBucketWidth',
                'userProfileIDs',
                'workspaceIDs',
            ],
        );

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/organizations/analytics/usage',
            query: Util::array_transform_keys(
                array_intersect_key($parsed, $query_params),
                [
                    'startingAt' => 'starting_at',
                    'actorIDs' => 'actor_ids',
                    'actorTypes' => 'actor_types',
                    'agentIDs' => 'agent_ids',
                    'apiKeyIDs' => 'api_key_ids',
                    'claudeProjectIDs' => 'claude_project_ids',
                    'claudeTagCategories' => 'claude_tag_categories',
                    'claudeTagUserIDs' => 'claude_tag_user_ids',
                    'contextWindows' => 'context_windows',
                    'deploymentIDs' => 'deployment_ids',
                    'endingAt' => 'ending_at',
                    'environmentIDs' => 'environment_ids',
                    'excludeDeletedUsers' => 'exclude_deleted_users',
                    'groupBy' => 'group_by',
                    'inferenceGeos' => 'inference_geos',
                    'orderBy' => 'order_by',
                    'organizationIDs' => 'organization_ids',
                    'rbacGroupIDs' => 'rbac_group_ids',
                    'serviceTiers' => 'service_tiers',
                    'sessionIDs' => 'session_ids',
                    'slackChannelIDs' => 'slack_channel_ids',
                    'timeBucketWidth' => 'time_bucket_width',
                    'userProfileIDs' => 'user_profile_ids',
                    'workspaceIDs' => 'workspace_ids',
                ],
            ),
            headers: Util::array_transform_keys(
                $header_params,
                ['betas' => 'anthropic-beta'],
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'analytics-usage-cost-2026-08-24',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.organization.analytics.usage.list',
                    route: '/v1/organizations/analytics/usage',
                    query: [
                        'actor_ids',
                        'actor_types',
                        'agent_ids',
                        'api_key_ids',
                        'claude_project_ids',
                        'claude_tag_categories',
                        'claude_tag_user_ids',
                        'context_windows',
                        'deployment_ids',
                        'ending_at',
                        'environment_ids',
                        'exclude_deleted_users',
                        'group_by',
                        'inference_geos',
                        'limit',
                        'models',
                        'order',
                        'order_by',
                        'organization_ids',
                        'page',
                        'products',
                        'rbac_group_ids',
                        'service_tiers',
                        'session_ids',
                        'slack_channel_ids',
                        'speeds',
                        'starting_at',
                        'tags',
                        'time_bucket_width',
                        'user_profile_ids',
                        'workspace_ids',
                    ],
                ),
            ),
            convert: BetaAnalyticsUsageItem::class,
            page: ReportPageCursor::class,
        );
    }
}
