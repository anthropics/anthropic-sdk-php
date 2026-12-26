<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Organization;

use Anthropic\Beta\Organization\ConnectorRequestBlocks\BlockNotRecordedException;
use Anthropic\Beta\Organization\ConnectorRequestBlocks\ConnectorRequestBlock;
use Anthropic\Beta\Organization\ConnectorRequestBlocks\ConnectorRequestBlockDeleteParams;
use Anthropic\Beta\Organization\ConnectorRequestBlocks\ConnectorRequestBlockListParams;
use Anthropic\Beta\Organization\ConnectorRequestBlocks\ConnectorRequestBlockRetrieveParams;
use Anthropic\Beta\Organization\ConnectorRequestBlocks\ConnectorRequestBlockSetParams;
use Anthropic\Beta\Organization\ConnectorRequestBlocks\DeletedConnectorRequestBlock;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface ConnectorRequestBlocksRawContract
{
    /**
     * @api
     *
     * @param string $directoryConnectorID Path param: ID of the connector's listing in the connector directory (prefixed `mcpd_`), the same ID as `directory_connector.id` on Connector Requests and Connector Request Blocks.
     * @param array<string,mixed>|ConnectorRequestBlockRetrieveParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|ConnectorRequestBlockListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<ConnectorRequestBlock>>
     *
     * @throws APIException
     */
    public function list(
        array|ConnectorRequestBlockListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $directoryConnectorID ID of the connector's listing in the connector directory (prefixed `mcpd_`), the same ID as `directory_connector.id` on Connector Requests and Connector Request Blocks.
     * @param array<string,mixed>|ConnectorRequestBlockDeleteParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $directoryConnectorID ID of the connector's listing in the connector directory (prefixed `mcpd_`), the same ID as `directory_connector.id` on Connector Requests and Connector Request Blocks.
     * @param array<string,mixed>|ConnectorRequestBlockSetParams $params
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
    ): BaseResponse;
}
