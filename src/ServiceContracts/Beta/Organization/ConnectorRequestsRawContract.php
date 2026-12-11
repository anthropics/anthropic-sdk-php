<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Organization;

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
use Anthropic\Beta\Organization\ConnectorRequests\TooManyConnectorRequestsException;
use Anthropic\Beta\Organization\Connectors\ConnectorPreviouslyRemovedException;
use Anthropic\Beta\Organization\Connectors\ConnectorRequiresSetupException;
use Anthropic\Beta\Organization\Connectors\ConnectorUnavailableException;
use Anthropic\CMEKKeyDisabledException;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface ConnectorRequestsRawContract
{
    /**
     * @api
     *
     * @param string $directoryConnectorID Path param: ID of the connector's listing in the connector directory (prefixed `mcpd_`), the same ID as `directory_connector.id` on Connector Requests and Connector Request Blocks.
     * @param array<string,mixed>|ConnectorRequestRetrieveParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|ConnectorRequestListParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $directoryConnectorID ID of the connector's listing in the connector directory (prefixed `mcpd_`), the same ID as `directory_connector.id` on Connector Requests and Connector Request Blocks.
     * @param array<string,mixed>|ConnectorRequestApproveParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $directoryConnectorID Path param: ID of the connector's listing in the connector directory (prefixed `mcpd_`), the same ID as `directory_connector.id` on Connector Requests and Connector Request Blocks.
     * @param array<string,mixed>|ConnectorRequestDenyParams $params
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
    ): BaseResponse;
}
