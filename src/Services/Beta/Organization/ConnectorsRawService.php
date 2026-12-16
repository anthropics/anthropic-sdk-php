<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\Connectors\Connector;
use Anthropic\Beta\Organization\Connectors\ConnectorListParams;
use Anthropic\Beta\Organization\Connectors\ConnectorListParams\InstallationSource;
use Anthropic\Beta\Organization\Connectors\ConnectorRetrieveParams;
use Anthropic\Beta\Organization\Connectors\TooManyConnectorsException;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\APICall;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Organization\ConnectorsRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class ConnectorsRawService implements ConnectorsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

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
     * @param array{
     *   organizationID?: string|null,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|ConnectorRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Connector>
     *
     * @throws APIException
     */
    public function retrieve(
        string $connectorID,
        array|ConnectorRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ConnectorRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(['organizationID']);

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/organizations/connectors/%1$s', $connectorID],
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
                    name: 'anthropic.organization.connectors.retrieve',
                    route: '/v1/organizations/connectors/{connector_id}',
                    query: ['organization_id'],
                    attributes: [
                        'anthropic.organization.connector.id' => $connectorID,
                    ],
                ),
            ),
            convert: Connector::class,
        );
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
     * @param array{
     *   createdAtGt?: \DateTimeInterface|null,
     *   createdAtGte?: \DateTimeInterface|null,
     *   createdAtLt?: \DateTimeInterface|null,
     *   createdAtLte?: \DateTimeInterface|null,
     *   directoryConnectorIDs?: list<string>|null,
     *   enabled?: bool|null,
     *   installationSource?: InstallationSource|value-of<InstallationSource>|null,
     *   limit?: int,
     *   organizationID?: string|null,
     *   page?: string|null,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|ConnectorListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<Connector>>
     *
     * @throws TooManyConnectorsException
     * @throws APIException
     */
    public function list(
        array|ConnectorListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ConnectorListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(
            [
                'createdAtGt',
                'createdAtGte',
                'createdAtLt',
                'createdAtLte',
                'directoryConnectorIDs',
                'enabled',
                'installationSource',
                'limit',
                'organizationID',
                'page',
            ],
        );

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/organizations/connectors',
            query: Util::array_transform_keys(
                array_intersect_key($parsed, $query_params),
                [
                    'createdAtGt' => 'created_at[gt]',
                    'createdAtGte' => 'created_at[gte]',
                    'createdAtLt' => 'created_at[lt]',
                    'createdAtLte' => 'created_at[lte]',
                    'directoryConnectorIDs' => 'directory_connector_ids',
                    'installationSource' => 'installation_source',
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
                    name: 'anthropic.organization.connectors.list',
                    route: '/v1/organizations/connectors',
                    query: [
                        'created_at[gt]',
                        'created_at[gte]',
                        'created_at[lt]',
                        'created_at[lte]',
                        'directory_connector_ids',
                        'enabled',
                        'installation_source',
                        'limit',
                        'organization_id',
                        'page',
                    ],
                ),
            ),
            convert: Connector::class,
            page: PageCursor::class,
        );
    }
}
