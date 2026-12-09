<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Organization\ConnectorRequests;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\ConnectorRequests\ConnectorRequestStatus;
use Anthropic\Beta\Organization\ConnectorRequests\Requesters\BetaConnectorRequestRequester;
use Anthropic\Beta\Organization\ConnectorRequests\TooManyConnectorRequestsException;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface RequestersContract
{
    /**
     * @api
     *
     * @param string $directoryConnectorID Path param: ID of the connector's listing in the connector directory (prefixed `mcpd_`), the same ID as `directory_connector.id` on Connector Requests and Connector Request Blocks.
     * @param list<string>|null $actorIDs Query param: Only these members' requests (user IDs, prefixed `user_`); at most 100.
     * @param int $limit Query param: Page size; default 20, max 100.
     * @param string|null $organizationID Query param: For a `read:compliance_org_data` or `read:org_audit` key created for all of a parent organization's linked organizations: a child organization of that parent to read instead of the organization the key was created in, given as the organization's UUID or its `org_`-prefixed ID. A value that is neither returns a 400; an organization that is not a child of the key's parent, or where the Connectors API is not available, returns a 404. Any other key may pass only its own organization's ID here; another organization returns a 404. A key with no organization of its own must always pass `organization_id`.
     * @param string|null $page Query param: Opaque cursor from a previous response's `next_page`.
     * @param list<string>|null $resolutionIDs Query param: Only the requests these decisions answered (`resolution_id` values, prefixed `rsln_`); at most 100.
     * @param list<ConnectorRequestStatus|value-of<ConnectorRequestStatus>>|null $status Query param: Only requests with these statuses. Omit for all.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `ce-connectors-2026-09-16` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @return PageCursor<BetaConnectorRequestRequester>
     *
     * @throws TooManyConnectorRequestsException
     * @throws APIException
     */
    public function list(
        string $directoryConnectorID,
        ?array $actorIDs = null,
        ?int $limit = null,
        ?string $organizationID = null,
        ?string $page = null,
        ?array $resolutionIDs = null,
        ?array $status = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): PageCursor;
}
