<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization\ConnectorRequests;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\ConnectorRequests\ConnectorRequestStatus;
use Anthropic\Beta\Organization\ConnectorRequests\Requesters\BetaConnectorRequestRequester;
use Anthropic\Beta\Organization\ConnectorRequests\TooManyConnectorRequestsException;
use Anthropic\Client;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Organization\ConnectorRequests\RequestersContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class RequestersService implements RequestersContract
{
    /**
     * @api
     */
    public RequestersRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new RequestersRawService($client);
    }

    /**
     * @api
     *
     * List the members who asked for one directory connector, one entry per request, newest
     * first.
     *
     * A member who asked again after a decision has one entry per request, and only current
     * members' requests are listed. The entries that one decision answered share its
     * `resolution_id`, so filter by `resolution_ids[]` to list the members one decision
     * answered. Returns `404` when no current member of the organization has asked for the
     * connector.
     *
     * **Accepted credentials:** an Admin API key with the `read:connectors` or `read:org_audit` scope, or a Compliance Access Key with the `read:compliance_org_data` scope. That scope is accepted only while the Compliance API is enabled.
     *
     * Every request must include the beta header `anthropic-beta: ce-connectors-2026-09-16`. A request without it returns `404`, exactly as if the endpoint did not exist. The Connectors API is in beta and is available to Claude Enterprise organizations only. It is not available to Claude Platform (Claude Console) organizations, or to organizations with HIPAA readiness enabled.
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
    ): PageCursor {
        $params = Util::removeNulls(
            [
                'actorIDs' => $actorIDs,
                'limit' => $limit,
                'organizationID' => $organizationID,
                'page' => $page,
                'resolutionIDs' => $resolutionIDs,
                'status' => $status,
                'betas' => $betas,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list($directoryConnectorID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
