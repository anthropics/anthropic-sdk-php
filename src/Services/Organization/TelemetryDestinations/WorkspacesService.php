<?php

declare(strict_types=1);

namespace Anthropic\Services\Organization\TelemetryDestinations;

use Anthropic\Client;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Util;
use Anthropic\Organization\TelemetryDestinations\Workspaces\DeletedTelemetryDestinationWorkspace;
use Anthropic\Organization\TelemetryDestinations\Workspaces\TelemetryDestinationWorkspace;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Organization\TelemetryDestinations\WorkspacesContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class WorkspacesService implements WorkspacesContract
{
    /**
     * @api
     */
    public WorkspacesRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new WorkspacesRawService($client);
    }

    /**
     * @api
     *
     * List the workspaces on a destination's workspace list, newest entry first.
     *
     * A destination whose `workspaces.type` is `all` doesn't have a list, so its page is empty. The list includes archived workspaces.
     *
     * See the [OpenTelemetry export guide](https://platform.claude.com/docs/en/manage-claude/opentelemetry/api#choose-workspaces-for-a-destination) to learn more about choosing the workspaces of a destination.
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
    ): PageCursor {
        $params = Util::removeNulls(['limit' => $limit, 'page' => $page]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list($destinationID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Add one workspace to a destination's workspace list.
     *
     * Under `include` the workspace's spans start going to the destination. Under `exclude` they stop. A list holds at most 1,000 workspaces.
     *
     * Adding a workspace that is already on the list changes nothing and returns the existing entry. An archived workspace that isn't on the list yet can't be added. A destination whose `workspaces.type` is `all` doesn't have a list, so the API returns 400. To change which workspaces such a destination covers, update its `workspaces`.
     *
     * See the [OpenTelemetry export guide](https://platform.claude.com/docs/en/manage-claude/opentelemetry/api#choose-workspaces-for-a-destination) to learn more about choosing the workspaces of a destination.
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
    ): TelemetryDestinationWorkspace {
        $params = Util::removeNulls(['destinationID' => $destinationID]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->add($workspaceID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Remove one workspace from a destination's workspace list.
     *
     * Under `include` the workspace's spans stop going to the destination. Under `exclude` they start. An archived workspace can be removed too.
     *
     * The API returns 404 when the workspace isn't on the list. A destination whose `workspaces.type` is `all` doesn't have a list, so the API returns 400.
     *
     * See the [OpenTelemetry export guide](https://platform.claude.com/docs/en/manage-claude/opentelemetry/api#choose-workspaces-for-a-destination) to learn more about choosing the workspaces of a destination.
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
    ): DeletedTelemetryDestinationWorkspace {
        $params = Util::removeNulls(['destinationID' => $destinationID]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->remove($workspaceID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
