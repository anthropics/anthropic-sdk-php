<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\ConnectorRequestBlocks\BlockNotRecordedException;
use Anthropic\Beta\Organization\ConnectorRequestBlocks\ConnectorRequestBlock;
use Anthropic\Beta\Organization\ConnectorRequestBlocks\ConnectorRequestBlockDeleteParams;
use Anthropic\Beta\Organization\ConnectorRequestBlocks\ConnectorRequestBlockListParams;
use Anthropic\Beta\Organization\ConnectorRequestBlocks\ConnectorRequestBlockRetrieveParams;
use Anthropic\Beta\Organization\ConnectorRequestBlocks\ConnectorRequestBlockSetParams;
use Anthropic\Beta\Organization\ConnectorRequestBlocks\DeletedConnectorRequestBlock;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\APICall;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;
use Anthropic\ServiceContracts\Beta\Organization\ConnectorRequestBlocksRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class ConnectorRequestBlocksRawService implements ConnectorRequestBlocksRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Retrieve the organization's Connector Request Block for one directory connector.
     *
     * Returns `404` when the connector is not blocked.
     *
     * **Accepted credentials:** an Admin API key with the `read:connectors` or `read:org_audit` scope, or a Compliance Access Key with the `read:compliance_org_data` scope. That scope is accepted only while the Compliance API is enabled.
     *
     * Every request must include the beta header `anthropic-beta: ce-connectors-2026-09-16`. A request without it returns `404`, exactly as if the endpoint did not exist. The Connectors API is in beta and is available to Claude Enterprise organizations only. It is not available to Claude Platform (Claude Console) organizations, or to organizations with HIPAA readiness enabled.
     *
     * @param string $directoryConnectorID Path param: ID of the connector's listing in the connector directory (prefixed `mcpd_`), the same ID as `directory_connector.id` on Connector Requests and Connector Request Blocks.
     * @param array{
     *   organizationID?: string|null,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|ConnectorRequestBlockRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ConnectorRequestBlock>
     *
     * @throws APIException
     */
    public function retrieve(
        string $directoryConnectorID,
        array|ConnectorRequestBlockRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ConnectorRequestBlockRetrieveParams::parseRequest(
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
                'v1/organizations/connector_request_blocks/%1$s',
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
                    name: 'anthropic.organization.connector_request_blocks.retrieve',
                    route: '/v1/organizations/connector_request_blocks/{directory_connector_id}',
                    query: ['organization_id'],
                    attributes: [
                        'anthropic.organization.connector_request_block.id' => $directoryConnectorID,
                    ],
                ),
            ),
            convert: ConnectorRequestBlock::class,
        );
    }

    /**
     * @api
     *
     * List the organization's Connector Request Blocks, the most recently set first.
     *
     * A Connector Request Block stops the organization's members from asking for one directory
     * connector in claude.ai. It is identified by `directory_connector.id` and has no ID of
     * its own. A block is set with the Set Connector Request Block endpoint, by denying a
     * Connector Request with `block`, or by an owner who declines the connector with a block
     * in claude.ai, and it does not expire. It is removed with the Delete Connector Request
     * Block endpoint, by approving the connector's Connector Request, or when an owner enables
     * the connector in claude.ai. A block can exist for a connector that nobody asked for,
     * and is independent of a Connector Request's `status`.
     *
     * **Accepted credentials:** an Admin API key with the `read:connectors` or `read:org_audit` scope, or a Compliance Access Key with the `read:compliance_org_data` scope. That scope is accepted only while the Compliance API is enabled.
     *
     * Every request must include the beta header `anthropic-beta: ce-connectors-2026-09-16`. A request without it returns `404`, exactly as if the endpoint did not exist. The Connectors API is in beta and is available to Claude Enterprise organizations only. It is not available to Claude Platform (Claude Console) organizations, or to organizations with HIPAA readiness enabled.
     *
     * @param array{
     *   limit?: int,
     *   organizationID?: string|null,
     *   page?: string|null,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|ConnectorRequestBlockListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<ConnectorRequestBlock>>
     *
     * @throws APIException
     */
    public function list(
        array|ConnectorRequestBlockListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ConnectorRequestBlockListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(['limit', 'organizationID', 'page']);

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/organizations/connector_request_blocks',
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
                    name: 'anthropic.organization.connector_request_blocks.list',
                    route: '/v1/organizations/connector_request_blocks',
                    query: ['limit', 'organization_id', 'page'],
                ),
            ),
            convert: ConnectorRequestBlock::class,
            page: PageCursor::class,
        );
    }

    /**
     * @api
     *
     * Remove the organization's Connector Request Block for one directory connector, so that
     * members can ask for the connector again.
     *
     * Nothing else changes: members waiting on the connector keep waiting, and the connector
     * is not enabled. Returns `404` when the connector is not blocked, including when its
     * block was already removed.
     *
     * **Accepted credentials:** an Admin API key with the `write:connector_requests` scope.
     *
     * Every request must include the beta header `anthropic-beta: ce-connectors-2026-09-16`. A request without it returns `404`, exactly as if the endpoint did not exist. The Connectors API is in beta and is available to Claude Enterprise organizations only. It is not available to Claude Platform (Claude Console) organizations, or to organizations with HIPAA readiness enabled.
     *
     * @param string $directoryConnectorID ID of the connector's listing in the connector directory (prefixed `mcpd_`), the same ID as `directory_connector.id` on Connector Requests and Connector Request Blocks.
     * @param array{
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>
     * }|ConnectorRequestBlockDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DeletedConnectorRequestBlock>
     *
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function delete(
        string $directoryConnectorID,
        array|ConnectorRequestBlockDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ConnectorRequestBlockDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: [
                'v1/organizations/connector_request_blocks/%1$s',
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
                    name: 'anthropic.organization.connector_request_blocks.delete',
                    route: '/v1/organizations/connector_request_blocks/{directory_connector_id}',
                    attributes: [
                        'anthropic.organization.connector_request_block.id' => $directoryConnectorID,
                    ],
                ),
            ),
            convert: DeletedConnectorRequestBlock::class,
        );
    }

    /**
     * @api
     *
     * Block one directory connector for the organization, whether or not any member asked
     * for it.
     *
     * Members can no longer ask for the connector, and every member waiting on it is denied,
     * as the Deny Connector Request endpoint does. The block is set whatever the Connector
     * Request's `status`. A block that is already present is left as it is and returned. Only
     * a connector that the connector directory lists and shows to the organization can be
     * blocked with this endpoint, and any other returns `404`. To block one that it no longer
     * shows, deny its Connector Request with `block`. A block on a connector that the
     * organization has enabled takes effect once the connector is removed.
     *
     * Setting a block is done in steps that each take effect on their own. A `503` means the
     * call may have stopped part of the way: members it denied stay denied, no block was
     * recorded, and repeating the call finishes it. A `503` with error code
     * `block_not_recorded` means that every waiting member was denied but the block was not
     * recorded. Repeat the call to finish. If the directory has stopped showing the
     * connector meanwhile, the repeat returns `404`, and denying its Connector Request with
     * `block` sets the block instead.
     *
     * **Accepted credentials:** an Admin API key with the `write:connector_requests` scope.
     *
     * Every request must include the beta header `anthropic-beta: ce-connectors-2026-09-16`. A request without it returns `404`, exactly as if the endpoint did not exist. The Connectors API is in beta and is available to Claude Enterprise organizations only. It is not available to Claude Platform (Claude Console) organizations, or to organizations with HIPAA readiness enabled.
     *
     * @param string $directoryConnectorID ID of the connector's listing in the connector directory (prefixed `mcpd_`), the same ID as `directory_connector.id` on Connector Requests and Connector Request Blocks.
     * @param array{
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>
     * }|ConnectorRequestBlockSetParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ConnectorRequestBlock>
     *
     * @throws SandboxEgressRestrictedException
     * @throws BlockNotRecordedException
     * @throws APIException
     */
    public function set(
        string $directoryConnectorID,
        array|ConnectorRequestBlockSetParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ConnectorRequestBlockSetParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'v1/organizations/connector_request_blocks/%1$s',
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
                    name: 'anthropic.organization.connector_request_blocks.set',
                    route: '/v1/organizations/connector_request_blocks/{directory_connector_id}',
                    attributes: [
                        'anthropic.organization.connector_request_block.id' => $directoryConnectorID,
                    ],
                ),
            ),
            convert: ConnectorRequestBlock::class,
        );
    }
}
