<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Organization;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\Connectors\Connector;
use Anthropic\Beta\Organization\Connectors\ConnectorListParams\InstallationSource;
use Anthropic\Beta\Organization\Connectors\TooManyConnectorsException;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface ConnectorsContract
{
    /**
     * @api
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
    ): Connector;

    /**
     * @api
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
    ): PageCursor;
}
