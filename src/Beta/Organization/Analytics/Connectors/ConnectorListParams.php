<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Analytics\Connectors;

use Anthropic\Beta\Organization\Analytics\AnalyticsConnectorGroupBy;
use Anthropic\Beta\Organization\Analytics\AnalyticsOrder;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Get per-connector usage for a given day, with cursor-based pagination.
 *
 * Returns connector usage metrics for the organization, sorted by connector
 * name. Connector names are normalized from their various sources — for
 * example, "Atlassian MCP server" and "mcp-atlassian" both appear as
 * "atlassian". Use `group_by[]` to break usage out per member, per RBAC
 * group, or per product surface, and `filter[]` to scope results; the
 * parameter descriptions list the supported dimensions. Available to
 * organizations on a Claude Enterprise plan. Requires an API key with the
 * `read:analytics` scope.
 *
 * @see Anthropic\Services\Beta\Organization\Analytics\ConnectorsService::list()
 *
 * @phpstan-type ConnectorListParamsShape = array{
 *   date?: string|null,
 *   endingDate?: string|null,
 *   filter?: list<string>|null,
 *   groupBy?: list<AnalyticsConnectorGroupBy|value-of<AnalyticsConnectorGroupBy>>|null,
 *   limit?: int|null,
 *   order?: null|AnalyticsOrder|value-of<AnalyticsOrder>,
 *   orderBy?: string|null,
 *   page?: string|null,
 *   startingDate?: string|null,
 * }
 */
final class ConnectorListParams implements BaseModel
{
    /** @use SdkModel<ConnectorListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * UTC date in YYYY-MM-DD format. The day to get connector usage for. Data is typically available with a 1-day lag (varies by query; the error for a too-recent date names the latest available day) and may be revised by a few percent over the following days. No earlier than 2026-01-01.
     */
    #[Optional(nullable: true)]
    public ?string $date;

    /**
     * UTC date in YYYY-MM-DD format. End of the date range (exclusive); only valid with `starting_date`. Data is typically available with a 1-day lag (varies by query; the error for a too-recent date names the latest available day), so this can be at most today — which is also the default when omitted, resolved once when the first page is served and reused for the rest of the pagination sequence. At most 366 days after `starting_date`.
     */
    #[Optional(nullable: true)]
    public ?string $endingDate;

    /**
     * Filters as `dimension:value`, e.g. `filter[]=rbac_group_id:{id}`. Repeat the param for OR within a dimension and across dimensions for AND. Supported dimensions on this endpoint: `connector_name`, `product`, `rbac_group_id`, `user_id`. Value forms: `connector_name` matches case-insensitively, a display name such as 'GitHub MCP' also matches its normalized stored form ('github'), and for rows whose `connector_name` is an opaque connector id the connector's display name (`connector_display_name`) also matches; `product` is one of `chat_cowork_unified`, `chat`, `claude_code`, `cowork`, or `office_agent`; `rbac_group_id` takes the tagged id (`rbac_group_...`, as emitted in responses and by the spend-limits API) or a bare group UUID, and matches users who held the group at any point during each covered UTC day (time-of-usage attribution); `user_id` takes a tagged user id (`user_...`), as emitted in responses. An unsupported dimension returns 400. At most 100 entries. `chat_cowork_unified` is accepted as a `product` value only where Chat and Cowork unified is available.
     *
     * @var list<string>|null $filter
     */
    #[Optional(list: 'string', nullable: true)]
    public ?array $filter;

    /**
     * Dimensions to break results out by (e.g. `group_by[]=user_id`). Supported on this endpoint: `product`, `rbac_group_id`, `user_id`. Grouped rows carry the requested dimension values as additional fields and paginate like ungrouped responses via `next_page`; an unsupported dimension returns 400. `rbac_group_id` attributes a user to every group they held at any point during each covered UTC day, so grouped rows are not an exclusive partition and can sum above org-level totals. At most 100 entries.
     *
     * @var list<value-of<AnalyticsConnectorGroupBy>>|null $groupBy
     */
    #[Optional(list: AnalyticsConnectorGroupBy::class, nullable: true)]
    public ?array $groupBy;

    /**
     * Number of results per page (1-1000, default 100).
     */
    #[Optional(nullable: true)]
    public ?int $limit;

    /**
     * Sort direction: `asc` or `desc`. Defaults to `asc` for the endpoint's sort column and to `desc` when `order_by` names a metric (a top-N ranking). Applies to `order_by`, or to the endpoint's default sort field when `order_by` is omitted.
     *
     * @var value-of<AnalyticsOrder>|null $order
     */
    #[Optional(enum: AnalyticsOrder::class, nullable: true)]
    public ?string $order;

    /**
     * Sort field. Supported on this endpoint: `connector_name`, `distinct_user_count`, `read_call_count`, `unclassified_call_count`, `write_call_count`. An unsupported value returns 400. The default is `connector_name`. Sending it, or `order` without `order_by`, returns 400 if the request also has `group_by[]` or a filter on `product`, `rbac_group_id`, or `user_id`. `read_call_count`, `write_call_count`, and `unclassified_call_count` return 400 when the requested dates include a day before 2026-05-29.
     */
    #[Optional(nullable: true)]
    public ?string $orderBy;

    /**
     * Opaque cursor from a previous response's `next_page` field.
     */
    #[Optional(nullable: true)]
    public ?string $page;

    /**
     * UTC date in YYYY-MM-DD format. Start of a date range (inclusive). Enables rollup mode: one row per entity aggregated over the whole range — addable counters are summed across days, and a distinct count is never summed where summing could double-count (a field's range value is recomputed exactly over the window, approximate via HLL with typical error under 2%, null, or — for the creation-event counts, whose per-day values cannot overlap — a per-day sum that is itself exact; each field's own description says which). Use either `date` or `starting_date`, not both. Data is typically available with a 1-day lag (varies by query; the error for a too-recent date names the latest available day) and may be revised by a few percent over the following days. No earlier than 2026-01-01.
     */
    #[Optional(nullable: true)]
    public ?string $startingDate;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<string>|null $filter
     * @param list<AnalyticsConnectorGroupBy|value-of<AnalyticsConnectorGroupBy>>|null $groupBy
     * @param AnalyticsOrder|value-of<AnalyticsOrder>|null $order
     */
    public static function with(
        ?string $date = null,
        ?string $endingDate = null,
        ?array $filter = null,
        ?array $groupBy = null,
        ?int $limit = null,
        AnalyticsOrder|string|null $order = null,
        ?string $orderBy = null,
        ?string $page = null,
        ?string $startingDate = null,
    ): self {
        $self = new self;

        null !== $date && $self['date'] = $date;
        null !== $endingDate && $self['endingDate'] = $endingDate;
        null !== $filter && $self['filter'] = $filter;
        null !== $groupBy && $self['groupBy'] = $groupBy;
        null !== $limit && $self['limit'] = $limit;
        null !== $order && $self['order'] = $order;
        null !== $orderBy && $self['orderBy'] = $orderBy;
        null !== $page && $self['page'] = $page;
        null !== $startingDate && $self['startingDate'] = $startingDate;

        return $self;
    }

    /**
     * UTC date in YYYY-MM-DD format. The day to get connector usage for. Data is typically available with a 1-day lag (varies by query; the error for a too-recent date names the latest available day) and may be revised by a few percent over the following days. No earlier than 2026-01-01.
     */
    public function withDate(?string $date): self
    {
        $self = clone $this;
        $self['date'] = $date;

        return $self;
    }

    /**
     * UTC date in YYYY-MM-DD format. End of the date range (exclusive); only valid with `starting_date`. Data is typically available with a 1-day lag (varies by query; the error for a too-recent date names the latest available day), so this can be at most today — which is also the default when omitted, resolved once when the first page is served and reused for the rest of the pagination sequence. At most 366 days after `starting_date`.
     */
    public function withEndingDate(?string $endingDate): self
    {
        $self = clone $this;
        $self['endingDate'] = $endingDate;

        return $self;
    }

    /**
     * Filters as `dimension:value`, e.g. `filter[]=rbac_group_id:{id}`. Repeat the param for OR within a dimension and across dimensions for AND. Supported dimensions on this endpoint: `connector_name`, `product`, `rbac_group_id`, `user_id`. Value forms: `connector_name` matches case-insensitively, a display name such as 'GitHub MCP' also matches its normalized stored form ('github'), and for rows whose `connector_name` is an opaque connector id the connector's display name (`connector_display_name`) also matches; `product` is one of `chat_cowork_unified`, `chat`, `claude_code`, `cowork`, or `office_agent`; `rbac_group_id` takes the tagged id (`rbac_group_...`, as emitted in responses and by the spend-limits API) or a bare group UUID, and matches users who held the group at any point during each covered UTC day (time-of-usage attribution); `user_id` takes a tagged user id (`user_...`), as emitted in responses. An unsupported dimension returns 400. At most 100 entries. `chat_cowork_unified` is accepted as a `product` value only where Chat and Cowork unified is available.
     *
     * @param list<string>|null $filter
     */
    public function withFilter(?array $filter): self
    {
        $self = clone $this;
        $self['filter'] = $filter;

        return $self;
    }

    /**
     * Dimensions to break results out by (e.g. `group_by[]=user_id`). Supported on this endpoint: `product`, `rbac_group_id`, `user_id`. Grouped rows carry the requested dimension values as additional fields and paginate like ungrouped responses via `next_page`; an unsupported dimension returns 400. `rbac_group_id` attributes a user to every group they held at any point during each covered UTC day, so grouped rows are not an exclusive partition and can sum above org-level totals. At most 100 entries.
     *
     * @param list<AnalyticsConnectorGroupBy|value-of<AnalyticsConnectorGroupBy>>|null $groupBy
     */
    public function withGroupBy(?array $groupBy): self
    {
        $self = clone $this;
        $self['groupBy'] = $groupBy;

        return $self;
    }

    /**
     * Number of results per page (1-1000, default 100).
     */
    public function withLimit(?int $limit): self
    {
        $self = clone $this;
        $self['limit'] = $limit;

        return $self;
    }

    /**
     * Sort direction: `asc` or `desc`. Defaults to `asc` for the endpoint's sort column and to `desc` when `order_by` names a metric (a top-N ranking). Applies to `order_by`, or to the endpoint's default sort field when `order_by` is omitted.
     *
     * @param AnalyticsOrder|value-of<AnalyticsOrder>|null $order
     */
    public function withOrder(AnalyticsOrder|string|null $order): self
    {
        $self = clone $this;
        $self['order'] = $order;

        return $self;
    }

    /**
     * Sort field. Supported on this endpoint: `connector_name`, `distinct_user_count`, `read_call_count`, `unclassified_call_count`, `write_call_count`. An unsupported value returns 400. The default is `connector_name`. Sending it, or `order` without `order_by`, returns 400 if the request also has `group_by[]` or a filter on `product`, `rbac_group_id`, or `user_id`. `read_call_count`, `write_call_count`, and `unclassified_call_count` return 400 when the requested dates include a day before 2026-05-29.
     */
    public function withOrderBy(?string $orderBy): self
    {
        $self = clone $this;
        $self['orderBy'] = $orderBy;

        return $self;
    }

    /**
     * Opaque cursor from a previous response's `next_page` field.
     */
    public function withPage(?string $page): self
    {
        $self = clone $this;
        $self['page'] = $page;

        return $self;
    }

    /**
     * UTC date in YYYY-MM-DD format. Start of a date range (inclusive). Enables rollup mode: one row per entity aggregated over the whole range — addable counters are summed across days, and a distinct count is never summed where summing could double-count (a field's range value is recomputed exactly over the window, approximate via HLL with typical error under 2%, null, or — for the creation-event counts, whose per-day values cannot overlap — a per-day sum that is itself exact; each field's own description says which). Use either `date` or `starting_date`, not both. Data is typically available with a 1-day lag (varies by query; the error for a too-recent date names the latest available day) and may be revised by a few percent over the following days. No earlier than 2026-01-01.
     */
    public function withStartingDate(?string $startingDate): self
    {
        $self = clone $this;
        $self['startingDate'] = $startingDate;

        return $self;
    }
}
