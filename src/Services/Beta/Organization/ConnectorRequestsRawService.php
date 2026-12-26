<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\BetaLegalAttestationRequiredException;
use Anthropic\Beta\Organization\ConnectorRequestBlocks\BlockNotRecordedException;
use Anthropic\Beta\Organization\ConnectorRequestBlocks\BlockNotRemovedException;
use Anthropic\Beta\Organization\ConnectorRequests\ConnectorRequest;
use Anthropic\Beta\Organization\ConnectorRequests\ConnectorRequestApprovedException;
use Anthropic\Beta\Organization\ConnectorRequests\ConnectorRequestApproveParams;
use Anthropic\Beta\Organization\ConnectorRequests\ConnectorRequestDeniedException;
use Anthropic\Beta\Organization\ConnectorRequests\ConnectorRequestDenyParams;
use Anthropic\Beta\Organization\ConnectorRequests\ConnectorRequestListParams;
use Anthropic\Beta\Organization\ConnectorRequests\ConnectorRequestRetrieveParams;
use Anthropic\Beta\Organization\ConnectorRequests\ConnectorRequestStatus;
use Anthropic\Beta\Organization\ConnectorRequests\TooManyConnectorRequestsException;
use Anthropic\Beta\Organization\Connectors\ConnectorPreviouslyRemovedException;
use Anthropic\Beta\Organization\Connectors\ConnectorRequiresSetupException;
use Anthropic\Beta\Organization\Connectors\ConnectorUnavailableException;
use Anthropic\Client;
use Anthropic\CMEKKeyDisabledException;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\APICall;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;
use Anthropic\ServiceContracts\Beta\Organization\ConnectorRequestsRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class ConnectorRequestsRawService implements ConnectorRequestsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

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
     * @param array{
     *   organizationID?: string|null,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|ConnectorRequestRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ConnectorRequest>
     *
     * @throws TooManyConnectorRequestsException
     * @throws APIException
     */
    public function retrieve(
        string $directoryConnectorID,
        array|ConnectorRequestRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ConnectorRequestRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(['organizationID']);

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'v1/organizations/connector_requests/%1$s',
                $directoryConnectorID,
            ],
            query: Util::array_transform_keys(
                array_intersect_key($parsed, $query_params),
                ['organizationID' => 'organization_id'],
            ),
            headers: Util::array_transform_keys(
                $header_params,
                ['betas' => 'anthropic-beta'],
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'ce-connectors-2026-09-16',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withAPICall(
                new APICall(
                    name: 'anthropic.organization.connector_requests.retrieve',
                    route: '/v1/organizations/connector_requests/{directory_connector_id}',
                    query: ['organization_id'],
                    attributes: [
                        'anthropic.organization.connector_request.id' => $directoryConnectorID,
                    ],
                ),
            ),
            convert: ConnectorRequest::class,
        );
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
     * @param array{
     *   actorIDs?: list<string>|null,
     *   directoryConnectorIDs?: list<string>|null,
     *   limit?: int,
     *   organizationID?: string|null,
     *   page?: string|null,
     *   status?: list<ConnectorRequestStatus|value-of<ConnectorRequestStatus>>|null,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|ConnectorRequestListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<ConnectorRequest>>
     *
     * @throws TooManyConnectorRequestsException
     * @throws APIException
     */
    public function list(
        array|ConnectorRequestListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ConnectorRequestListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(
            [
                'actorIDs',
                'directoryConnectorIDs',
                'limit',
                'organizationID',
                'page',
                'status',
            ],
        );

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/organizations/connector_requests',
            query: Util::array_transform_keys(
                array_intersect_key($parsed, $query_params),
                [
                    'actorIDs' => 'actor_ids',
                    'directoryConnectorIDs' => 'directory_connector_ids',
                    'organizationID' => 'organization_id',
                ],
            ),
            headers: Util::array_transform_keys(
                $header_params,
                ['betas' => 'anthropic-beta'],
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'ce-connectors-2026-09-16',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withAPICall(
                new APICall(
                    name: 'anthropic.organization.connector_requests.list',
                    route: '/v1/organizations/connector_requests',
                    query: [
                        'actor_ids',
                        'directory_connector_ids',
                        'limit',
                        'organization_id',
                        'page',
                        'status',
                    ],
                ),
            ),
            convert: ConnectorRequest::class,
            page: PageCursor::class,
        );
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
     * @param array{
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>
     * }|ConnectorRequestApproveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ConnectorRequest>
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
        array|ConnectorRequestApproveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ConnectorRequestApproveParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'v1/organizations/connector_requests/%1$s/approve',
                $directoryConnectorID,
            ],
            headers: Util::array_transform_keys(
                $parsed,
                ['betas' => 'anthropic-beta'],
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'ce-connectors-2026-09-16',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withAPICall(
                new APICall(
                    name: 'anthropic.organization.connector_requests.approve',
                    route: '/v1/organizations/connector_requests/{directory_connector_id}/approve',
                    attributes: [
                        'anthropic.organization.connector_request.id' => $directoryConnectorID,
                    ],
                ),
            ),
            convert: ConnectorRequest::class,
        );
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
     * @param array{
     *   block?: bool, betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>
     * }|ConnectorRequestDenyParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ConnectorRequest>
     *
     * @throws ConnectorRequestApprovedException
     * @throws TooManyConnectorRequestsException
     * @throws SandboxEgressRestrictedException
     * @throws BlockNotRecordedException
     * @throws APIException
     */
    public function deny(
        string $directoryConnectorID,
        array|ConnectorRequestDenyParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ConnectorRequestDenyParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['betas' => 'anthropic-beta'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'v1/organizations/connector_requests/%1$s/deny',
                $directoryConnectorID,
            ],
            headers: Util::array_transform_keys(
                array_intersect_key(
                    $parsed,
                    array_flip(array_keys($header_params)),
                ),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params)),
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'ce-connectors-2026-09-16',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withAPICall(
                new APICall(
                    name: 'anthropic.organization.connector_requests.deny',
                    route: '/v1/organizations/connector_requests/{directory_connector_id}/deny',
                    attributes: [
                        'anthropic.organization.connector_request.id' => $directoryConnectorID,
                    ],
                ),
            ),
            convert: ConnectorRequest::class,
        );
    }
}
