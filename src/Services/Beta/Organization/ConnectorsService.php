<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\Connectors\Connector;
use Anthropic\Beta\Organization\Connectors\ConnectorListParams\InstallationSource;
use Anthropic\Beta\Organization\Connectors\TooManyConnectorsException;
use Anthropic\Client;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Organization\ConnectorsContract;
use Anthropic\Services\Beta\Organization\Connectors\RBACRolesService;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class ConnectorsService implements ConnectorsContract
{
    /**
     * @api
     */
    public ConnectorsRawService $raw;

    /**
     * @api
     */
    public RBACRolesService $rbacRoles;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new ConnectorsRawService($client);
        $this->rbacRoles = new RBACRolesService($client);
    }

    /**
     * @api
     *
     * Retrieve one of the organization's Connectors by ID.
     *
     * A connector the organization has removed returns `404`.
     *
     * **Accepted credentials:** an Admin API key with the `read:connectors` or `read:org_audit` scope, or a Compliance Access Key with the `read:compliance_org_data` scope. That scope is accepted only while the Compliance API is enabled.
     *
     * Every request must include the beta header `anthropic-beta: ce-connectors-2026-09-16`. A request without it returns `404`, exactly as if the endpoint did not exist. The Connectors API is in beta and is available to Claude Enterprise organizations only. It is not available to Claude Platform (Claude Console) organizations, or to organizations with HIPAA readiness enabled.
     *
     * @param string $connectorID Path param: ID of the Connector (prefixed `mcpsrv_`).
     * @param string|null $organizationID Query param: For a `read:compliance_org_data` or `read:org_audit` key created for all of a parent organization's linked organizations: a child organization of that parent to read instead of the organization the key was created in, given as the organization's UUID or its `org_`-prefixed ID. A value that is neither returns a 400; an organization that is not a child of the key's parent, or where the Connectors API is not available, returns a 404. Any other key may pass only its own organization's ID here; another organization returns a 404. A key with no organization of its own must always pass `organization_id`.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `ce-connectors-2026-09-16` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $connectorID,
        ?string $organizationID = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): Connector {
        $params = Util::removeNulls(
            ['organizationID' => $organizationID, 'betas' => $betas]
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($connectorID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List the organization's Connectors, the most recently added first.
     *
     * A Connector is a remote MCP server the organization has added for its members: from
     * the connector directory in claude.ai, as a custom connector by URL, by approving a
     * Connector Request, or added by Anthropic (see `created_by`). A removed connector is not
     * listed. `enabled` is the owner's on/off switch, and `tool_policies` are the most the
     * owner lets members allow for each tool, with `*` as the connector-wide default. What
     * each RBAC Role grants for a connector is on the List Connector RBAC Roles endpoint.
     *
     * **Accepted credentials:** an Admin API key with the `read:connectors` or `read:org_audit` scope, or a Compliance Access Key with the `read:compliance_org_data` scope. That scope is accepted only while the Compliance API is enabled.
     *
     * Every request must include the beta header `anthropic-beta: ce-connectors-2026-09-16`. A request without it returns `404`, exactly as if the endpoint did not exist. The Connectors API is in beta and is available to Claude Enterprise organizations only. It is not available to Claude Platform (Claude Console) organizations, or to organizations with HIPAA readiness enabled.
     *
     * @param \DateTimeInterface|null $createdAtGt Query param: RFC 3339 timestamp bound; combine [gte], [gt], [lte], [lt].
     * @param \DateTimeInterface|null $createdAtGte Query param: RFC 3339 timestamp bound; combine [gte], [gt], [lte], [lt].
     * @param \DateTimeInterface|null $createdAtLt Query param: RFC 3339 timestamp bound; combine [gte], [gt], [lte], [lt].
     * @param \DateTimeInterface|null $createdAtLte Query param: RFC 3339 timestamp bound; combine [gte], [gt], [lte], [lt].
     * @param list<string>|null $directoryConnectorIDs Query param: Only connectors added from these directory listings (prefixed `mcpd_`); at most 100.
     * @param bool|null $enabled Query param: Only connectors whose `enabled` switch has this value.
     * @param InstallationSource|value-of<InstallationSource>|null $installationSource Query param: Only connectors added this way: `directory` or `custom`.
     * @param int $limit Query param: Page size; default 20, max 100.
     * @param string|null $organizationID Query param: For a `read:compliance_org_data` or `read:org_audit` key created for all of a parent organization's linked organizations: a child organization of that parent to read instead of the organization the key was created in, given as the organization's UUID or its `org_`-prefixed ID. A value that is neither returns a 400; an organization that is not a child of the key's parent, or where the Connectors API is not available, returns a 404. Any other key may pass only its own organization's ID here; another organization returns a 404. A key with no organization of its own must always pass `organization_id`.
     * @param string|null $page Query param: Opaque cursor from a previous response's `next_page`.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `ce-connectors-2026-09-16` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @return PageCursor<Connector>
     *
     * @throws TooManyConnectorsException
     * @throws APIException
     */
    public function list(
        ?\DateTimeInterface $createdAtGt = null,
        ?\DateTimeInterface $createdAtGte = null,
        ?\DateTimeInterface $createdAtLt = null,
        ?\DateTimeInterface $createdAtLte = null,
        ?array $directoryConnectorIDs = null,
        ?bool $enabled = null,
        InstallationSource|string|null $installationSource = null,
        ?int $limit = null,
        ?string $organizationID = null,
        ?string $page = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): PageCursor {
        $params = Util::removeNulls(
            [
                'createdAtGt' => $createdAtGt,
                'createdAtGte' => $createdAtGte,
                'createdAtLt' => $createdAtLt,
                'createdAtLte' => $createdAtLte,
                'directoryConnectorIDs' => $directoryConnectorIDs,
                'enabled' => $enabled,
                'installationSource' => $installationSource,
                'limit' => $limit,
                'organizationID' => $organizationID,
                'page' => $page,
                'betas' => $betas,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
