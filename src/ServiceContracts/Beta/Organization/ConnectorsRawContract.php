<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Organization;

use Anthropic\Beta\Organization\Connectors\Connector;
use Anthropic\Beta\Organization\Connectors\ConnectorListParams;
use Anthropic\Beta\Organization\Connectors\ConnectorRetrieveParams;
use Anthropic\Beta\Organization\Connectors\TooManyConnectorsException;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface ConnectorsRawContract
{
    /**
     * @api
     *
     * @param string $connectorID Path param: ID of the Connector (prefixed `mcpsrv_`).
     * @param array<string,mixed>|ConnectorRetrieveParams $params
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
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|ConnectorListParams $params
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
    ): BaseResponse;
}
