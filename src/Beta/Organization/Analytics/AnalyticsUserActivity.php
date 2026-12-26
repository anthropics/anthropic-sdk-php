<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Analytics;

use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Per-user activity data for a given day.
 *
 * @phpstan-import-type AnalyticsChatMetricsShape from \Anthropic\Beta\Organization\Analytics\AnalyticsChatMetrics
 * @phpstan-import-type AnalyticsClaudeCodeMetricsShape from \Anthropic\Beta\Organization\Analytics\AnalyticsClaudeCodeMetrics
 * @phpstan-import-type AnalyticsCoworkMetricsShape from \Anthropic\Beta\Organization\Analytics\AnalyticsCoworkMetrics
 * @phpstan-import-type AnalyticsDesignMetricsShape from \Anthropic\Beta\Organization\Analytics\AnalyticsDesignMetrics
 * @phpstan-import-type AnalyticsOfficeMetricsShape from \Anthropic\Beta\Organization\Analytics\AnalyticsOfficeMetrics
 * @phpstan-import-type AnalyticsScienceMetricsShape from \Anthropic\Beta\Organization\Analytics\AnalyticsScienceMetrics
 * @phpstan-import-type AnalyticsUserShape from \Anthropic\Beta\Organization\Analytics\AnalyticsUser
 * @phpstan-import-type AnalyticsChatCoworkUnifiedMetricsShape from \Anthropic\Beta\Organization\Analytics\AnalyticsChatCoworkUnifiedMetrics
 * @phpstan-import-type AnalyticsClaudeTagMetricsShape from \Anthropic\Beta\Organization\Analytics\AnalyticsClaudeTagMetrics
 *
 * @phpstan-type AnalyticsUserActivityShape = array{
 *   chatMetrics: AnalyticsChatMetrics|AnalyticsChatMetricsShape,
 *   claudeAppsTaggedRequestCount: int|null,
 *   claudeCodeMetrics: AnalyticsClaudeCodeMetrics|AnalyticsClaudeCodeMetricsShape,
 *   connectorFileDownloadCount: int|null,
 *   connectorFileUploadCount: int|null,
 *   coworkMetrics: AnalyticsCoworkMetrics|AnalyticsCoworkMetricsShape,
 *   designMetrics: AnalyticsDesignMetrics|AnalyticsDesignMetricsShape,
 *   distinctUserCount: int|null,
 *   officeMetrics: AnalyticsOfficeMetrics|AnalyticsOfficeMetricsShape,
 *   scienceMetrics: AnalyticsScienceMetrics|AnalyticsScienceMetricsShape,
 *   user: null|AnalyticsUser|AnalyticsUserShape,
 *   webSearchCount: int,
 *   chatCoworkUnifiedMetrics?: null|AnalyticsChatCoworkUnifiedMetrics|AnalyticsChatCoworkUnifiedMetricsShape,
 *   claudeTagMetrics?: null|AnalyticsClaudeTagMetrics|AnalyticsClaudeTagMetricsShape,
 *   lastActivityDate?: string|null,
 *   rbacGroupID?: string|null,
 *   rbacGroupName?: string|null,
 * }
 */
final class AnalyticsUserActivity implements BaseModel
{
    /** @use SdkModel<AnalyticsUserActivityShape> */
    use SdkModel;

    /**
     * Claude.ai activity metrics for a single user on a given day.
     */
    #[Required('chat_metrics')]
    public AnalyticsChatMetrics $chatMetrics;

    /**
     * Number of the user's requests to Claude models that ran under a tag, across all products. A request in a project counts if the project has a tag. Any other request counts if its chat or session has one. A recent day's count can still grow. Null if tags aren't available to the organization, the date range is over 31 days, rows are grouped, the request filters by `rbac_group_id` or `project_id`, or the counts can't be read.
     */
    #[Required('claude_apps_tagged_request_count')]
    public ?int $claudeAppsTaggedRequestCount;

    /**
     * Claude Code activity metrics for a single user on a given day.
     */
    #[Required('claude_code_metrics')]
    public AnalyticsClaudeCodeMetrics $claudeCodeMetrics;

    /**
     * Number of completed connector file downloads by the user, into any product. File content that a connector takes or returns inside a tool call does not count, which leaves out the Google Drive, Gmail and Microsoft 365 connectors. A transfer on a day when the user had no other activity is not reported. Null if the organization has a customer-managed encryption key, on a row filtered by project, when no covered day was measured, and when the value cannot be read for the request. Counted from 2026-12-14; a date range that starts earlier covers only the days since.
     */
    #[Required('connector_file_download_count')]
    public ?int $connectorFileDownloadCount;

    /**
     * Number of completed connector file uploads by the user, from any product. File content that a connector takes or returns inside a tool call does not count, which leaves out the Google Drive, Gmail and Microsoft 365 connectors. A transfer on a day when the user had no other activity is not reported. Null if the organization has a customer-managed encryption key, on a row filtered by project, when no covered day was measured, and when the value cannot be read for the request. Counted from 2026-12-14; a date range that starts earlier covers only the days since.
     */
    #[Required('connector_file_upload_count')]
    public ?int $connectorFileUploadCount;

    /**
     * Cowork activity metrics for a single user on a given day.
     */
    #[Required('cowork_metrics')]
    public AnalyticsCoworkMetrics $coworkMetrics;

    /**
     * Claude Design activity metrics for a single user on a given day.
     */
    #[Required('design_metrics')]
    public AnalyticsDesignMetrics $designMetrics;

    /**
     * Number of distinct active users represented by this row. Only set for grouped rollups (`group_by[]`); null for per-user rows. In date-range mode, recomputed as an exact distinct count of the group's active members over the requested window, never a sum of per-day values.
     */
    #[Required('distinct_user_count')]
    public ?int $distinctUserCount;

    /**
     * Office Agent activity metrics for a single user on a given day, broken out by Office product.
     */
    #[Required('office_metrics')]
    public AnalyticsOfficeMetrics $officeMetrics;

    /**
     * Claude Science activity metrics for a single user on a given day.
     */
    #[Required('science_metrics')]
    public AnalyticsScienceMetrics $scienceMetrics;

    /**
     * The user this row describes. Null on rows aggregated across users.
     */
    #[Required]
    public ?AnalyticsUser $user;

    /**
     * Number of web searches performed
     */
    #[Required('web_search_count')]
    public int $webSearchCount;

    /**
     * Activity recorded while the member had Chat and Cowork unified (Cowork's features inside claude.ai chat) turned on, split into `chat` (chat activity) and `sessions` (Cowork activity). Omitted from the response where Chat and Cowork unified is not available.
     */
    #[Optional('chat_cowork_unified_metrics', nullable: true)]
    public ?AnalyticsChatCoworkUnifiedMetrics $chatCoworkUnifiedMetrics;

    /**
     * Claude Tag activity in Slack by a user who has linked a Claude account. Activity by Slack users who have not linked an account appears only in the `/summaries` Claude Tag counts, so these rows do not add up to those counts. Omitted from the response on deployments that do not offer Claude Tag reporting.
     */
    #[Optional('claude_tag_metrics', nullable: true)]
    public ?AnalyticsClaudeTagMetrics $claudeTagMetrics;

    /**
     * Most recent UTC day (YYYY-MM-DD) on which the user had any counted activity, within the requested window: equal to the requested `date` in single-day mode, and to the latest active day from `starting_date` (inclusive) to `ending_date` (exclusive) in date-range rollup mode — never a day earlier than the window start. On filtered requests (`filter[]`) only days matching the filter count: with `filter[]=rbac_group_id:{id}` it is the last day the user was active while a member of that group, consistent with the row's other metrics. On grouped (`group_by[]`) rows it is the latest day any member of the group was active (the requested `date` in single-day mode). Omitted from the response while last-activity reporting is not enabled for this organization.
     */
    #[Optional('last_activity_date', nullable: true)]
    public ?string $lastActivityDate;

    /**
     * Tagged RBAC group identifier (`rbac_group_...`), matching the spend-limits API spelling. Present only when the request grouped by `rbac_group_id`.
     */
    #[Optional('rbac_group_id', nullable: true)]
    public ?string $rbacGroupID;

    /**
     * Resolved RBAC group display name, alongside `rbac_group_id` when name resolution is available. Null if the group has been deleted or its name could not be resolved; `rbac_group_id` remains the stable key.
     */
    #[Optional('rbac_group_name', nullable: true)]
    public ?string $rbacGroupName;

    /**
     * `new AnalyticsUserActivity()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AnalyticsUserActivity::with(
     *   chatMetrics: ...,
     *   claudeAppsTaggedRequestCount: ...,
     *   claudeCodeMetrics: ...,
     *   connectorFileDownloadCount: ...,
     *   connectorFileUploadCount: ...,
     *   coworkMetrics: ...,
     *   designMetrics: ...,
     *   distinctUserCount: ...,
     *   officeMetrics: ...,
     *   scienceMetrics: ...,
     *   user: ...,
     *   webSearchCount: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AnalyticsUserActivity())
     *   ->withChatMetrics(...)
     *   ->withClaudeAppsTaggedRequestCount(...)
     *   ->withClaudeCodeMetrics(...)
     *   ->withConnectorFileDownloadCount(...)
     *   ->withConnectorFileUploadCount(...)
     *   ->withCoworkMetrics(...)
     *   ->withDesignMetrics(...)
     *   ->withDistinctUserCount(...)
     *   ->withOfficeMetrics(...)
     *   ->withScienceMetrics(...)
     *   ->withUser(...)
     *   ->withWebSearchCount(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param AnalyticsChatMetrics|AnalyticsChatMetricsShape $chatMetrics
     * @param AnalyticsClaudeCodeMetrics|AnalyticsClaudeCodeMetricsShape $claudeCodeMetrics
     * @param AnalyticsCoworkMetrics|AnalyticsCoworkMetricsShape $coworkMetrics
     * @param AnalyticsDesignMetrics|AnalyticsDesignMetricsShape $designMetrics
     * @param AnalyticsOfficeMetrics|AnalyticsOfficeMetricsShape $officeMetrics
     * @param AnalyticsScienceMetrics|AnalyticsScienceMetricsShape $scienceMetrics
     * @param AnalyticsUser|AnalyticsUserShape|null $user
     * @param AnalyticsChatCoworkUnifiedMetrics|AnalyticsChatCoworkUnifiedMetricsShape|null $chatCoworkUnifiedMetrics
     * @param AnalyticsClaudeTagMetrics|AnalyticsClaudeTagMetricsShape|null $claudeTagMetrics
     */
    public static function with(
        AnalyticsChatMetrics|array $chatMetrics,
        ?int $claudeAppsTaggedRequestCount,
        AnalyticsClaudeCodeMetrics|array $claudeCodeMetrics,
        ?int $connectorFileDownloadCount,
        ?int $connectorFileUploadCount,
        AnalyticsCoworkMetrics|array $coworkMetrics,
        AnalyticsDesignMetrics|array $designMetrics,
        ?int $distinctUserCount,
        AnalyticsOfficeMetrics|array $officeMetrics,
        AnalyticsScienceMetrics|array $scienceMetrics,
        AnalyticsUser|array|null $user,
        int $webSearchCount,
        AnalyticsChatCoworkUnifiedMetrics|array|null $chatCoworkUnifiedMetrics = null,
        AnalyticsClaudeTagMetrics|array|null $claudeTagMetrics = null,
        ?string $lastActivityDate = null,
        ?string $rbacGroupID = null,
        ?string $rbacGroupName = null,
    ): self {
        $self = new self;

        $self['chatMetrics'] = $chatMetrics;
        $self['claudeAppsTaggedRequestCount'] = $claudeAppsTaggedRequestCount;
        $self['claudeCodeMetrics'] = $claudeCodeMetrics;
        $self['connectorFileDownloadCount'] = $connectorFileDownloadCount;
        $self['connectorFileUploadCount'] = $connectorFileUploadCount;
        $self['coworkMetrics'] = $coworkMetrics;
        $self['designMetrics'] = $designMetrics;
        $self['distinctUserCount'] = $distinctUserCount;
        $self['officeMetrics'] = $officeMetrics;
        $self['scienceMetrics'] = $scienceMetrics;
        $self['user'] = $user;
        $self['webSearchCount'] = $webSearchCount;

        null !== $chatCoworkUnifiedMetrics && $self['chatCoworkUnifiedMetrics'] = $chatCoworkUnifiedMetrics;
        null !== $claudeTagMetrics && $self['claudeTagMetrics'] = $claudeTagMetrics;
        null !== $lastActivityDate && $self['lastActivityDate'] = $lastActivityDate;
        null !== $rbacGroupID && $self['rbacGroupID'] = $rbacGroupID;
        null !== $rbacGroupName && $self['rbacGroupName'] = $rbacGroupName;

        return $self;
    }

    /**
     * Claude.ai activity metrics for a single user on a given day.
     *
     * @param AnalyticsChatMetrics|AnalyticsChatMetricsShape $chatMetrics
     */
    public function withChatMetrics(
        AnalyticsChatMetrics|array $chatMetrics
    ): self {
        $self = clone $this;
        $self['chatMetrics'] = $chatMetrics;

        return $self;
    }

    /**
     * Number of the user's requests to Claude models that ran under a tag, across all products. A request in a project counts if the project has a tag. Any other request counts if its chat or session has one. A recent day's count can still grow. Null if tags aren't available to the organization, the date range is over 31 days, rows are grouped, the request filters by `rbac_group_id` or `project_id`, or the counts can't be read.
     */
    public function withClaudeAppsTaggedRequestCount(
        ?int $claudeAppsTaggedRequestCount
    ): self {
        $self = clone $this;
        $self['claudeAppsTaggedRequestCount'] = $claudeAppsTaggedRequestCount;

        return $self;
    }

    /**
     * Claude Code activity metrics for a single user on a given day.
     *
     * @param AnalyticsClaudeCodeMetrics|AnalyticsClaudeCodeMetricsShape $claudeCodeMetrics
     */
    public function withClaudeCodeMetrics(
        AnalyticsClaudeCodeMetrics|array $claudeCodeMetrics
    ): self {
        $self = clone $this;
        $self['claudeCodeMetrics'] = $claudeCodeMetrics;

        return $self;
    }

    /**
     * Number of completed connector file downloads by the user, into any product. File content that a connector takes or returns inside a tool call does not count, which leaves out the Google Drive, Gmail and Microsoft 365 connectors. A transfer on a day when the user had no other activity is not reported. Null if the organization has a customer-managed encryption key, on a row filtered by project, when no covered day was measured, and when the value cannot be read for the request. Counted from 2026-12-14; a date range that starts earlier covers only the days since.
     */
    public function withConnectorFileDownloadCount(
        ?int $connectorFileDownloadCount
    ): self {
        $self = clone $this;
        $self['connectorFileDownloadCount'] = $connectorFileDownloadCount;

        return $self;
    }

    /**
     * Number of completed connector file uploads by the user, from any product. File content that a connector takes or returns inside a tool call does not count, which leaves out the Google Drive, Gmail and Microsoft 365 connectors. A transfer on a day when the user had no other activity is not reported. Null if the organization has a customer-managed encryption key, on a row filtered by project, when no covered day was measured, and when the value cannot be read for the request. Counted from 2026-12-14; a date range that starts earlier covers only the days since.
     */
    public function withConnectorFileUploadCount(
        ?int $connectorFileUploadCount
    ): self {
        $self = clone $this;
        $self['connectorFileUploadCount'] = $connectorFileUploadCount;

        return $self;
    }

    /**
     * Cowork activity metrics for a single user on a given day.
     *
     * @param AnalyticsCoworkMetrics|AnalyticsCoworkMetricsShape $coworkMetrics
     */
    public function withCoworkMetrics(
        AnalyticsCoworkMetrics|array $coworkMetrics
    ): self {
        $self = clone $this;
        $self['coworkMetrics'] = $coworkMetrics;

        return $self;
    }

    /**
     * Claude Design activity metrics for a single user on a given day.
     *
     * @param AnalyticsDesignMetrics|AnalyticsDesignMetricsShape $designMetrics
     */
    public function withDesignMetrics(
        AnalyticsDesignMetrics|array $designMetrics
    ): self {
        $self = clone $this;
        $self['designMetrics'] = $designMetrics;

        return $self;
    }

    /**
     * Number of distinct active users represented by this row. Only set for grouped rollups (`group_by[]`); null for per-user rows. In date-range mode, recomputed as an exact distinct count of the group's active members over the requested window, never a sum of per-day values.
     */
    public function withDistinctUserCount(?int $distinctUserCount): self
    {
        $self = clone $this;
        $self['distinctUserCount'] = $distinctUserCount;

        return $self;
    }

    /**
     * Office Agent activity metrics for a single user on a given day, broken out by Office product.
     *
     * @param AnalyticsOfficeMetrics|AnalyticsOfficeMetricsShape $officeMetrics
     */
    public function withOfficeMetrics(
        AnalyticsOfficeMetrics|array $officeMetrics
    ): self {
        $self = clone $this;
        $self['officeMetrics'] = $officeMetrics;

        return $self;
    }

    /**
     * Claude Science activity metrics for a single user on a given day.
     *
     * @param AnalyticsScienceMetrics|AnalyticsScienceMetricsShape $scienceMetrics
     */
    public function withScienceMetrics(
        AnalyticsScienceMetrics|array $scienceMetrics
    ): self {
        $self = clone $this;
        $self['scienceMetrics'] = $scienceMetrics;

        return $self;
    }

    /**
     * The user this row describes. Null on rows aggregated across users.
     *
     * @param AnalyticsUser|AnalyticsUserShape|null $user
     */
    public function withUser(AnalyticsUser|array|null $user): self
    {
        $self = clone $this;
        $self['user'] = $user;

        return $self;
    }

    /**
     * Number of web searches performed
     */
    public function withWebSearchCount(int $webSearchCount): self
    {
        $self = clone $this;
        $self['webSearchCount'] = $webSearchCount;

        return $self;
    }

    /**
     * Activity recorded while the member had Chat and Cowork unified (Cowork's features inside claude.ai chat) turned on, split into `chat` (chat activity) and `sessions` (Cowork activity). Omitted from the response where Chat and Cowork unified is not available.
     *
     * @param AnalyticsChatCoworkUnifiedMetrics|AnalyticsChatCoworkUnifiedMetricsShape|null $chatCoworkUnifiedMetrics
     */
    public function withChatCoworkUnifiedMetrics(
        AnalyticsChatCoworkUnifiedMetrics|array|null $chatCoworkUnifiedMetrics
    ): self {
        $self = clone $this;
        $self['chatCoworkUnifiedMetrics'] = $chatCoworkUnifiedMetrics;

        return $self;
    }

    /**
     * Claude Tag activity in Slack by a user who has linked a Claude account. Activity by Slack users who have not linked an account appears only in the `/summaries` Claude Tag counts, so these rows do not add up to those counts. Omitted from the response on deployments that do not offer Claude Tag reporting.
     *
     * @param AnalyticsClaudeTagMetrics|AnalyticsClaudeTagMetricsShape|null $claudeTagMetrics
     */
    public function withClaudeTagMetrics(
        AnalyticsClaudeTagMetrics|array|null $claudeTagMetrics
    ): self {
        $self = clone $this;
        $self['claudeTagMetrics'] = $claudeTagMetrics;

        return $self;
    }

    /**
     * Most recent UTC day (YYYY-MM-DD) on which the user had any counted activity, within the requested window: equal to the requested `date` in single-day mode, and to the latest active day from `starting_date` (inclusive) to `ending_date` (exclusive) in date-range rollup mode — never a day earlier than the window start. On filtered requests (`filter[]`) only days matching the filter count: with `filter[]=rbac_group_id:{id}` it is the last day the user was active while a member of that group, consistent with the row's other metrics. On grouped (`group_by[]`) rows it is the latest day any member of the group was active (the requested `date` in single-day mode). Omitted from the response while last-activity reporting is not enabled for this organization.
     */
    public function withLastActivityDate(?string $lastActivityDate): self
    {
        $self = clone $this;
        $self['lastActivityDate'] = $lastActivityDate;

        return $self;
    }

    /**
     * Tagged RBAC group identifier (`rbac_group_...`), matching the spend-limits API spelling. Present only when the request grouped by `rbac_group_id`.
     */
    public function withRBACGroupID(?string $rbacGroupID): self
    {
        $self = clone $this;
        $self['rbacGroupID'] = $rbacGroupID;

        return $self;
    }

    /**
     * Resolved RBAC group display name, alongside `rbac_group_id` when name resolution is available. Null if the group has been deleted or its name could not be resolved; `rbac_group_id` remains the stable key.
     */
    public function withRBACGroupName(?string $rbacGroupName): self
    {
        $self = clone $this;
        $self['rbacGroupName'] = $rbacGroupName;

        return $self;
    }
}
