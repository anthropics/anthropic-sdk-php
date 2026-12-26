<?php

declare(strict_types=1);

namespace Anthropic\Services\Organization\TelemetryDestinations;

use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\APICall;
use Anthropic\Organization\TelemetryDestinations\Workspaces\DeletedTelemetryDestinationWorkspace;
use Anthropic\Organization\TelemetryDestinations\Workspaces\TelemetryDestinationWorkspace;
use Anthropic\Organization\TelemetryDestinations\Workspaces\WorkspaceAddParams;
use Anthropic\Organization\TelemetryDestinations\Workspaces\WorkspaceListParams;
use Anthropic\Organization\TelemetryDestinations\Workspaces\WorkspaceRemoveParams;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Organization\TelemetryDestinations\WorkspacesRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class WorkspacesRawService implements WorkspacesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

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
     * @param array{limit?: int, page?: string}|WorkspaceListParams $params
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
    ): BaseResponse {
        [$parsed, $options] = WorkspaceListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'v1/organizations/telemetry_destinations/%1$s/workspaces',
                $destinationID,
            ],
            query: $parsed,
            options: $options->withAPICall(
                new APICall(
                    name: 'anthropic.organization.telemetry_destinations.workspaces.list',
                    route: '/v1/organizations/telemetry_destinations/{destination_id}/workspaces',
                    query: ['limit', 'page'],
                    attributes: [
                        'anthropic.organization.telemetry_destination.id' => $destinationID,
                    ],
                ),
            ),
            convert: TelemetryDestinationWorkspace::class,
            page: PageCursor::class,
        );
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
     * @param array{destinationID: string}|WorkspaceAddParams $params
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
    ): BaseResponse {
        [$parsed, $options] = WorkspaceAddParams::parseRequest(
            $params,
            $requestOptions,
        );
        $destinationID = $parsed['destinationID'];
        unset($parsed['destinationID']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'v1/organizations/telemetry_destinations/%1$s/workspaces/%2$s',
                $destinationID,
                $workspaceID,
            ],
            options: $options->withAPICall(
                new APICall(
                    name: 'anthropic.organization.telemetry_destinations.workspaces.add',
                    route: '/v1/organizations/telemetry_destinations/{destination_id}/workspaces/{workspace_id}',
                    attributes: [
                        'anthropic.organization.telemetry_destination.id' => $destinationID,
                        'anthropic.organization.telemetry_destination.workspace.id' => $workspaceID,
                    ],
                ),
            ),
            convert: TelemetryDestinationWorkspace::class,
        );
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
     * @param array{destinationID: string}|WorkspaceRemoveParams $params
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
    ): BaseResponse {
        [$parsed, $options] = WorkspaceRemoveParams::parseRequest(
            $params,
            $requestOptions,
        );
        $destinationID = $parsed['destinationID'];
        unset($parsed['destinationID']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: [
                'v1/organizations/telemetry_destinations/%1$s/workspaces/%2$s',
                $destinationID,
                $workspaceID,
            ],
            options: $options->withAPICall(
                new APICall(
                    name: 'anthropic.organization.telemetry_destinations.workspaces.remove',
                    route: '/v1/organizations/telemetry_destinations/{destination_id}/workspaces/{workspace_id}',
                    attributes: [
                        'anthropic.organization.telemetry_destination.id' => $destinationID,
                        'anthropic.organization.telemetry_destination.workspace.id' => $workspaceID,
                    ],
                ),
            ),
            convert: DeletedTelemetryDestinationWorkspace::class,
        );
    }
}
