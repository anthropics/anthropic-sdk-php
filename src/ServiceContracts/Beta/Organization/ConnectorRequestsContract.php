<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Organization;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\BetaLegalAttestationRequiredException;
use Anthropic\Beta\Organization\ConnectorRequestBlocks\BlockNotRecordedException;
use Anthropic\Beta\Organization\ConnectorRequestBlocks\BlockNotRemovedException;
use Anthropic\Beta\Organization\ConnectorRequests\ConnectorRequest;
use Anthropic\Beta\Organization\ConnectorRequests\ConnectorRequestApprovedException;
use Anthropic\Beta\Organization\ConnectorRequests\ConnectorRequestDeniedException;
use Anthropic\Beta\Organization\ConnectorRequests\ConnectorRequestStatus;
use Anthropic\Beta\Organization\ConnectorRequests\TooManyConnectorRequestsException;
use Anthropic\Beta\Organization\Connectors\ConnectorPreviouslyRemovedException;
use Anthropic\Beta\Organization\Connectors\ConnectorRequiresSetupException;
use Anthropic\Beta\Organization\Connectors\ConnectorUnavailableException;
use Anthropic\CMEKKeyDisabledException;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface ConnectorRequestsContract
{
    /**
     * @api
     *
     * @param string $directoryConnectorID Path param: ID of the connector's listing in the connector directory (prefixed `mcpd_`), the same ID as `directory_connector.id` on Connector Requests and Connector Request Blocks.
     * @param string|null $organizationID Query param: For a `read:compliance_org_data` or `read:org_audit` key created for all of a parent organization's linked organizations: a child organization of that parent to read instead of the organization the key was created in, given as the organization's UUID or its `org_`-prefixed ID. A value that is neither returns a 400; an organization that is not a child of the key's parent, or where the Connectors API is not available, returns a 404. Any other key may pass only its own organization's ID here; another organization returns a 404. A key with no organization of its own must always pass `organization_id`.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `ce-connectors-2026-09-16` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws TooManyConnectorRequestsException
     * @throws APIException
     */
    public function retrieve(
        string $directoryConnectorID,
        ?string $organizationID = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): ConnectorRequest;

    /**
     * @api
     *
     * @param list<string>|null $actorIDs Query param: Only the Connector Requests these members asked for (user IDs, prefixed `user_`); at most 100.
     * @param list<string>|null $directoryConnectorIDs Query param: Only the Connector Requests for these directory connectors (prefixed `mcpd_`); at most 100.
     * @param int $limit Query param: Page size; default 20, max 100.
     * @param string|null $organizationID Query param: For a `read:compliance_org_data` or `read:org_audit` key created for all of a parent organization's linked organizations: a child organization of that parent to read instead of the organization the key was created in, given as the organization's UUID or its `org_`-prefixed ID. A value that is neither returns a 400; an organization that is not a child of the key's parent, or where the Connectors API is not available, returns a 404. Any other key may pass only its own organization's ID here; another organization returns a 404. A key with no organization of its own must always pass `organization_id`.
     * @param string|null $page Query param: Opaque cursor from a previous response's `next_page`.
     * @param list<ConnectorRequestStatus|value-of<ConnectorRequestStatus>>|null $status Query param: Only Connector Requests with these statuses. Omit for all.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `ce-connectors-2026-09-16` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @return PageCursor<ConnectorRequest>
     *
     * @throws TooManyConnectorRequestsException
     * @throws APIException
     */
    public function list(
        ?array $actorIDs = null,
        ?array $directoryConnectorIDs = null,
        ?int $limit = null,
        ?string $organizationID = null,
        ?string $page = null,
        ?array $status = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): PageCursor;

    /**
     * @api
     *
     * @param string $directoryConnectorID ID of the connector's listing in the connector directory (prefixed `mcpd_`), the same ID as `directory_connector.id` on Connector Requests and Connector Request Blocks.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas This endpoint is in beta: requests must send `ce-connectors-2026-09-16` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws CMEKKeyDisabledException
     * @throws ConnectorPreviouslyRemovedException
     * @throws ConnectorRequestDeniedException
     * @throws ConnectorRequiresSetupException
     * @throws ConnectorUnavailableException
     * @throws BetaLegalAttestationRequiredException
     * @throws TooManyConnectorRequestsException
     * @throws SandboxEgressRestrictedException
     * @throws BlockNotRemovedException
     * @throws APIException
     */
    public function approve(
        string $directoryConnectorID,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): ConnectorRequest;

    /**
     * @api
     *
     * @param string $directoryConnectorID Path param: ID of the connector's listing in the connector directory (prefixed `mcpd_`), the same ID as `directory_connector.id` on Connector Requests and Connector Request Blocks.
     * @param bool $block Body param: Also set a Connector Request Block on the connector, so that members can no longer ask for it. Defaults to `false`.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `ce-connectors-2026-09-16` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws ConnectorRequestApprovedException
     * @throws TooManyConnectorRequestsException
     * @throws SandboxEgressRestrictedException
     * @throws BlockNotRecordedException
     * @throws APIException
     */
    public function deny(
        string $directoryConnectorID,
        ?bool $block = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): ConnectorRequest;
}
