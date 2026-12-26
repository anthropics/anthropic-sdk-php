<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Organization\TelemetryDestinations;

use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Organization\TelemetryDestinations\Workspaces\DeletedTelemetryDestinationWorkspace;
use Anthropic\Organization\TelemetryDestinations\Workspaces\TelemetryDestinationWorkspace;
use Anthropic\Organization\TelemetryDestinations\Workspaces\WorkspaceAddParams;
use Anthropic\Organization\TelemetryDestinations\Workspaces\WorkspaceListParams;
use Anthropic\Organization\TelemetryDestinations\Workspaces\WorkspaceRemoveParams;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface WorkspacesRawContract
{
    /**
     * @api
     *
     * @param string $destinationID ID of the destination (`tdst_...`).
     * @param array<string,mixed>|WorkspaceListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<TelemetryDestinationWorkspace>>
     *
     * @throws APIException
     */
    public function list(
        string $destinationID,
        array|WorkspaceListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $workspaceID ID of the workspace to add (`wrkspc_...`).
     * @param array<string,mixed>|WorkspaceAddParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<TelemetryDestinationWorkspace>
     *
     * @throws APIException
     */
    public function add(
        string $workspaceID,
        array|WorkspaceAddParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $workspaceID ID of the workspace to remove (`wrkspc_...`).
     * @param array<string,mixed>|WorkspaceRemoveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DeletedTelemetryDestinationWorkspace>
     *
     * @throws APIException
     */
    public function remove(
        string $workspaceID,
        array|WorkspaceRemoveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
