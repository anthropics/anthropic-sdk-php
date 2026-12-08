<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Organization\ConnectorRequests;

use Anthropic\Beta\Organization\ConnectorRequests\Requesters\BetaConnectorRequestRequester;
use Anthropic\Beta\Organization\ConnectorRequests\Requesters\RequesterListParams;
use Anthropic\Beta\Organization\ConnectorRequests\TooManyConnectorRequestsException;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface RequestersRawContract
{
    /**
     * @api
     *
     * @param string $directoryConnectorID Path param: ID of the connector's listing in the connector directory (prefixed `mcpd_`), the same ID as `directory_connector.id` on Connector Requests and Connector Request Blocks.
     * @param array<string,mixed>|RequesterListParams $params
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
    ): BaseResponse;
}
