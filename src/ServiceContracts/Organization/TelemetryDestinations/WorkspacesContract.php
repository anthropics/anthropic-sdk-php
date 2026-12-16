<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Organization\TelemetryDestinations;

use Anthropic\Core\Exceptions\APIException;
use Anthropic\Organization\TelemetryDestinations\Workspaces\DeletedTelemetryDestinationWorkspace;
use Anthropic\Organization\TelemetryDestinations\Workspaces\TelemetryDestinationWorkspace;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface WorkspacesContract
{
    /**
     * @api
     *
     * @param string $destinationID ID of the destination (`tdst_...`).
     * @param int $limit Number of entries to return per page, between 1 and 1,000. Defaults to 20.
     * @param string $page Opaque cursor from a previous response's `next_page`. Leave it out to get the first page.
     * @param RequestOpts|null $requestOptions
     *
     * @return PageCursor<TelemetryDestinationWorkspace>
     *
     * @throws APIException
     */
    public function list(
        string $destinationID,
        ?int $limit = null,
        ?string $page = null,
        RequestOptions|array|null $requestOptions = null,
    ): PageCursor;

    /**
     * @api
     *
     * @param string $workspaceID ID of the workspace to add (`wrkspc_...`).
     * @param string $destinationID ID of the destination (`tdst_...`).
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function add(
        string $workspaceID,
        string $destinationID,
        RequestOptions|array|null $requestOptions = null,
    ): TelemetryDestinationWorkspace;

    /**
     * @api
     *
     * @param string $workspaceID ID of the workspace to remove (`wrkspc_...`).
     * @param string $destinationID ID of the destination (`tdst_...`).
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function remove(
        string $workspaceID,
        string $destinationID,
        RequestOptions|array|null $requestOptions = null,
    ): DeletedTelemetryDestinationWorkspace;
}
