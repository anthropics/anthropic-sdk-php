<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Organization\Plugins;

use Anthropic\Core\Exceptions\APIException;
use Anthropic\Organization\Plugins\Shares\PluginShare;
use Anthropic\Organization\Plugins\Shares\ShareListParams\TargetType;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface SharesContract
{
    /**
     * @api
     *
     * @param string $pluginID ID of the Plugin (prefixed `plugin_`).
     * @param int $limit Number of items to return per page.
     *
     * Defaults to `20`. Ranges from `1` to `100`.
     * @param string|null $organizationID For a `read:org_audit` or `read:compliance_org_data` key created for all of a parent organization's linked organizations: a child organization of that parent to read instead of the organization the key was created in, given as the organization's UUID or its `org_`-prefixed ID. A value that is neither returns a 400; an organization that is not a child of the key's parent, or where the Plugins API is not available, returns a 404. Any other key may pass only its own organization's ID here; another organization returns a 404. A key with no organization of its own must always pass `organization_id`.
     * @param string|null $page Optionally set to the `next_page` token from the previous response.
     * @param TargetType|value-of<TargetType>|null $targetType Only shares with this kind of target: `organization` (every member), `rbac_group` (one RBAC Group), or `organization_member` (one member).
     * @param RequestOpts|null $requestOptions
     *
     * @return PageCursor<PluginShare>
     *
     * @throws APIException
     */
    public function list(
        string $pluginID,
        ?int $limit = null,
        ?string $organizationID = null,
        ?string $page = null,
        TargetType|string|null $targetType = null,
        RequestOptions|array|null $requestOptions = null,
    ): PageCursor;
}
