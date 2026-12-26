<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization\ConnectorRequests;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\ConnectorRequests\ConnectorRequestStatus;
use Anthropic\Beta\Organization\ConnectorRequests\Requesters\BetaConnectorRequestRequester;
use Anthropic\Beta\Organization\ConnectorRequests\Requesters\RequesterListParams;
use Anthropic\Beta\Organization\ConnectorRequests\TooManyConnectorRequestsException;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\APICall;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Organization\ConnectorRequests\RequestersRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class RequestersRawService implements RequestersRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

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
     * @param array{
     *   actorIDs?: list<string>|null,
     *   limit?: int,
     *   organizationID?: string|null,
     *   page?: string|null,
     *   resolutionIDs?: list<string>|null,
     *   status?: list<ConnectorRequestStatus|value-of<ConnectorRequestStatus>>|null,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|RequesterListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<BetaConnectorRequestRequester>>
     *
     * @throws TooManyConnectorRequestsException
     * @throws APIException
     */
    public function list(
        string $directoryConnectorID,
        array|RequesterListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = RequesterListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(
            [
                'actorIDs',
                'limit',
                'organizationID',
                'page',
                'resolutionIDs',
                'status',
            ],
        );

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'v1/organizations/connector_requests/%1$s/requesters',
                $directoryConnectorID,
            ],
            query: Util::array_transform_keys(
                array_intersect_key($parsed, $query_params),
                [
                    'actorIDs' => 'actor_ids',
                    'organizationID' => 'organization_id',
                    'resolutionIDs' => 'resolution_ids',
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
                    name: 'anthropic.organization.connector_requests.requesters.list',
                    route: '/v1/organizations/connector_requests/{directory_connector_id}/requesters',
                    query: [
                        'actor_ids',
                        'limit',
                        'organization_id',
                        'page',
                        'resolution_ids',
                        'status',
                    ],
                    attributes: [
                        'anthropic.organization.connector_request.id' => $directoryConnectorID,
                    ],
                ),
            ),
            convert: BetaConnectorRequestRequester::class,
            page: PageCursor::class,
        );
    }
}
