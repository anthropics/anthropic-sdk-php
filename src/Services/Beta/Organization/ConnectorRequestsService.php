<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization;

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
use Anthropic\Client;
use Anthropic\CMEKKeyDisabledException;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;
use Anthropic\ServiceContracts\Beta\Organization\ConnectorRequestsContract;
use Anthropic\Services\Beta\Organization\ConnectorRequests\RequestersService;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class ConnectorRequestsService implements ConnectorRequestsContract
{
    /**
     * @api
     */
    public ConnectorRequestsRawService $raw;

    /**
     * @api
     */
    public RequestersService $requesters;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new ConnectorRequestsRawService($client);
        $this->requesters = new RequestersService($client);
    }

    /**
     * @api
     *
     * Retrieve the organization's Connector Request for one directory connector.
     *
     * Returns `404` when no current member of the organization has asked for the connector.
     *
     * **Accepted credentials:** an Admin API key with the `read:connectors` or `read:org_audit` scope, or a Compliance Access Key with the `read:compliance_org_data` scope. That scope is accepted only while the Compliance API is enabled.
     *
     * Every request must include the beta header `anthropic-beta: ce-connectors-2026-09-16`. A request without it returns `404`, exactly as if the endpoint did not exist. The Connectors API is in beta and is available to Claude Enterprise organizations only. It is not available to Claude Platform (Claude Console) organizations, or to organizations with HIPAA readiness enabled.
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
    ): ConnectorRequest {
        $params = Util::removeNulls(
            ['organizationID' => $organizationID, 'betas' => $betas]
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($directoryConnectorID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List the organization's Connector Requests, the most recently requested first.
     *
     * A Connector Request gathers the requests that the organization's members make, in
     * claude.ai's connector directory, for one connector. There is one per directory connector
     * that a current member has asked for, identified by `directory_connector.id`, with no ID
     * of its own. Its `status` is `pending` while any member is waiting for a decision, and
     * otherwise reports the most recent decision, made through this API or by an owner in
     * claude.ai. When a member asks again after a decision, the same Connector Request
     * returns to `pending`. Only current members' requests count: when a member leaves,
     * their requests stop counting, and a Connector Request with no requester left is no
     * longer returned.
     *
     * Filters combine, and apply again on every page, so a Connector Request decided while
     * you page through `status[]=pending` drops out of later pages, and one asked for again
     * while you page can appear twice or be skipped. A recent decision or block change,
     * made through this API or in claude.ai, may not show in reads right away.
     *
     * **Accepted credentials:** an Admin API key with the `read:connectors` or `read:org_audit` scope, or a Compliance Access Key with the `read:compliance_org_data` scope. That scope is accepted only while the Compliance API is enabled.
     *
     * Every request must include the beta header `anthropic-beta: ce-connectors-2026-09-16`. A request without it returns `404`, exactly as if the endpoint did not exist. The Connectors API is in beta and is available to Claude Enterprise organizations only. It is not available to Claude Platform (Claude Console) organizations, or to organizations with HIPAA readiness enabled.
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
    ): PageCursor {
        $params = Util::removeNulls(
            [
                'actorIDs' => $actorIDs,
                'directoryConnectorIDs' => $directoryConnectorIDs,
                'limit' => $limit,
                'organizationID' => $organizationID,
                'page' => $page,
                'status' => $status,
                'betas' => $betas,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Approve the organization's Connector Request for one directory connector: enable the
     * connector for the organization and approve every member waiting on it.
     *
     * The connector is enabled exactly as when an owner enables it in claude.ai with no
     * options: under the listing's name and URL, without managed sign-in, and with no RBAC
     * Role assignment, so members whose role grants all connectors can use it at once. Every
     * waiting member is approved, with this key as `resolved_by` and one new `resolution_id`,
     * any Connector Request Block on the connector is removed, and the returned Connector
     * Request's `connector_id` is the enabled Connector's ID. If the organization already has
     * a Connector for the listing, nothing is created and the members are approved against it.
     *
     * The call is accepted while the Connector Request is `pending` or `approved`. While it is
     * `approved` and the organization still has the Connector, the call enables nothing and
     * only removes any block. While it is `denied`, the call returns a `400` with error code
     * `connector_request_denied`, because enabling a connector with nobody waiting would
     * leave the status `denied`. Enable the connector in claude.ai's settings instead, or
     * remove any Connector Request Block and approve after a member asks again.
     *
     * Some connectors cannot be enabled through this API while the organization has no
     * Connector for the listing, and return a `400`: one that needs input at enable time that
     * only claude.ai's settings can take (`connector_requires_setup`, whose `details.setup`
     * says which input), one the organization enabled earlier and has since removed
     * (`connector_previously_removed`), any connector while the organization must accept
     * legal terms each time it enables one (`legal_attestation_required`), and one that
     * cannot be enabled in claude.ai either (`connector_unavailable`). In the first three
     * cases an owner can enable the connector in claude.ai, which approves this request; in
     * the last, deny the request so that the members waiting on it are answered. Approvals
     * that enable a connector are also rate limited for each organization, beyond the Admin
     * API's request limits, and a `429` means nothing changed.
     *
     * Approving is done in steps that each take effect on their own. A `503` means the call
     * may have stopped part of the way: a Connector it enabled stays enabled, members it
     * approved stay approved, and repeating the call finishes it. A `503` with error code
     * `block_not_removed` means that everything but removing the block was done. Repeat the
     * call, or delete the Connector Request Block, to finish.
     *
     * **Accepted credentials:** an Admin API key with the `write:connector_requests` scope.
     *
     * Every request must include the beta header `anthropic-beta: ce-connectors-2026-09-16`. A request without it returns `404`, exactly as if the endpoint did not exist. The Connectors API is in beta and is available to Claude Enterprise organizations only. It is not available to Claude Platform (Claude Console) organizations, or to organizations with HIPAA readiness enabled.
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
    ): ConnectorRequest {
        $params = Util::removeNulls(['betas' => $betas]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->approve($directoryConnectorID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Deny the organization's Connector Request for one directory connector: every member
     * waiting on it is denied, and with `block` the connector is also blocked, so that
     * members can no longer ask for it.
     *
     * The denial uses this key as `resolved_by` and one new `resolution_id`. Members are not
     * emailed, and claude.ai shows them the outcome. The call is also accepted as a retry
     * while the Connector Request is `denied`, and then sets the block if `block` is true
     * and no block is set yet. While the Connector Request is `approved`, the call returns a `400`
     * with error code `connector_request_approved`. Set a Connector Request Block instead if
     * members should not be able to ask for the connector again.
     *
     * Denying is done in steps that each take effect on their own. A `503` means the call may
     * have stopped part of the way: members it denied stay denied, and repeating the call
     * finishes it. A `503` with error code `block_not_recorded` means that the members were
     * denied but the block was not recorded. Repeat the call to finish.
     *
     * **Accepted credentials:** an Admin API key with the `write:connector_requests` scope.
     *
     * Every request must include the beta header `anthropic-beta: ce-connectors-2026-09-16`. A request without it returns `404`, exactly as if the endpoint did not exist. The Connectors API is in beta and is available to Claude Enterprise organizations only. It is not available to Claude Platform (Claude Console) organizations, or to organizations with HIPAA readiness enabled.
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
    ): ConnectorRequest {
        $params = Util::removeNulls(['block' => $block, 'betas' => $betas]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->deny($directoryConnectorID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
