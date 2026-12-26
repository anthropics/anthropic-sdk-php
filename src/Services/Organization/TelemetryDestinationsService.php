<?php

declare(strict_types=1);

namespace Anthropic\Services\Organization;

use Anthropic\Client;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Util;
use Anthropic\Organization\TelemetryDestinations\DeletedTelemetryDestination;
use Anthropic\Organization\TelemetryDestinations\TelemetryDestination;
use Anthropic\Organization\TelemetryDestinations\TelemetryDestinationStateDisabledParams;
use Anthropic\Organization\TelemetryDestinations\TelemetryDestinationStateEnabledParams;
use Anthropic\Organization\TelemetryDestinations\TelemetryDestinationTestResponse;
use Anthropic\Organization\TelemetryDestinations\TelemetryDestinationTracesParams;
use Anthropic\Organization\TelemetryDestinations\TelemetryDestinationWorkspacesAllParams;
use Anthropic\Organization\TelemetryDestinations\TelemetryDestinationWorkspacesExcludeParams;
use Anthropic\Organization\TelemetryDestinations\TelemetryDestinationWorkspacesIncludeParams;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Organization\TelemetryDestinationsContract;
use Anthropic\Services\Organization\TelemetryDestinations\WorkspacesService;

/**
 * @phpstan-import-type TelemetryDestinationWorkspacesParamsShape from \Anthropic\Organization\TelemetryDestinations\TelemetryDestinationWorkspacesParams
 * @phpstan-import-type TelemetryDestinationTracesParamsShape from \Anthropic\Organization\TelemetryDestinations\TelemetryDestinationTracesParams
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 * @phpstan-import-type TelemetryDestinationStateParamsShape from \Anthropic\Organization\TelemetryDestinations\TelemetryDestinationStateParams
 */
final class TelemetryDestinationsService implements TelemetryDestinationsContract
{
    /**
     * @api
     */
    public TelemetryDestinationsRawService $raw;

    /**
     * @api
     */
    public WorkspacesService $workspaces;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new TelemetryDestinationsRawService($client);
        $this->workspaces = new WorkspacesService($client);
    }

    /**
     * @api
     *
     * Register an OpenTelemetry destination for the organization.
     *
     * The destination starts in state `enabled`. An organization can have at most 10 destinations, including disabled ones.
     *
     * See the [OpenTelemetry export guide](https://platform.claude.com/docs/en/manage-claude/opentelemetry/api#add-a-destination) to learn more about adding a destination.
     *
     * @param string $endpointURL The base URL of your collector's OTLP/HTTP endpoint, for example `https://gateway.example.com`.
     *
     * The URL must use `https` and a hostname, not an IP address. The port, if given, must be 443. The URL must not contain a query string, a fragment, or a username and password. At most 2,048 characters.
     *
     * A path prefix, such as `/otlp`, is allowed. Don't include the per-signal path (`/v1/traces`), because the API appends it on delivery. If your collector takes traces on another path, also set `traces.endpoint_url`.
     * @param TelemetryDestinationWorkspacesParamsShape $workspaces Which of the organization's workspaces the destination covers.
     * @param string|null $displayName Human-readable name for the destination. Optional. 1 to 255 characters.
     * @param array<string,string> $headers Request headers that the API sends with every delivery, typically your collector's authentication header (for example `authorization`).
     *
     * The API never returns the values. Reads show only `header_names`.
     *
     * At most 20 headers. Names are at most 128 characters. Two names can't differ only in case. Values are printable ASCII, at most 4,096 characters, and can't begin or end with a space. Names and values together are at most 16,384 bytes.
     *
     * Reserved names are rejected, for example `host`, `cookie`, `user-agent`, and names that start with `content-`, `proxy-`, `x-forwarded-`, or `anthropic-`. For this check, `_` in a name counts as `-`.
     * @param TelemetryDestinationTracesParams|TelemetryDestinationTracesParamsShape|null $traces The settings for the traces that the destination receives. If you leave it out, every setting takes its default.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        string $endpointURL,
        TelemetryDestinationWorkspacesAllParams|array|TelemetryDestinationWorkspacesIncludeParams|TelemetryDestinationWorkspacesExcludeParams $workspaces,
        ?string $displayName = null,
        ?array $headers = null,
        TelemetryDestinationTracesParams|array|null $traces = null,
        RequestOptions|array|null $requestOptions = null,
    ): TelemetryDestination {
        $params = Util::removeNulls(
            [
                'endpointURL' => $endpointURL,
                'workspaces' => $workspaces,
                'displayName' => $displayName,
                'headers' => $headers,
                'traces' => $traces,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Read a destination's configuration, state, and most recent delivery results.
     *
     * See the [OpenTelemetry export guide](https://platform.claude.com/docs/en/manage-claude/opentelemetry/api#delivery-and-health) to learn how the API delivers spans and when it disables a destination.
     *
     * @param string $destinationID ID of the destination (`tdst_...`).
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $destinationID,
        RequestOptions|array|null $requestOptions = null,
    ): TelemetryDestination {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($destinationID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Change a telemetry destination's settings, its state, or which workspaces it covers.
     *
     * Send at least one field. Omitted fields keep their stored values, except the registered headers, which a change of the endpoint's hostname or port removes. Only `display_name`, `traces`, `traces.endpoint_url`, `traces.content_mode`, `traces.max_content_bytes`, and individual `headers` values accept `null`.
     *
     * If another request changes the destination while the update runs, the API returns a 409 `conflict_error`. Read the destination again, then retry the update.
     *
     * See the [OpenTelemetry export guide](https://platform.claude.com/docs/en/manage-claude/opentelemetry/api#delivery-and-health) to learn more about changing a destination.
     *
     * @param string $destinationID ID of the destination (`tdst_...`).
     * @param string|null $displayName New human-readable name, 1 to 255 characters. Null clears it.
     * @param string $endpointURL The new base URL of the destination's OTLP/HTTP endpoint. The same rules as on create apply.
     *
     * A change of hostname or port first removes every registered header, so send the headers for the new endpoint in the same request. When the destination has a `traces.endpoint_url`, such a change must also set `traces.endpoint_url` to a URL with the new hostname and port, or to `null`. A change of the path alone keeps the headers.
     * @param array<string,string|null>|null $headers Headers to set or remove. The API merges them into the destination's headers by name.
     *
     * Names compare case-insensitively. A string value sets or replaces that header. A `null` value removes it. Headers that you omit don't change. The field itself can't be `null`.
     *
     * A request that sets a header value must also include `endpoint_url`. The current URL is accepted.
     *
     * The resulting set must stay within the same limits as on create. When the request sets a value, each stored value that it doesn't set counts as 4,096 bytes toward the 16,384-byte limit, because you can't read its real length. So to change one header of a destination that has four or more other headers, send the values of the others again in the same request.
     * @param TelemetryDestinationStateParamsShape $state Whether the destination receives deliveries after the update. The field can't be `null`.
     * @param TelemetryDestinationTracesParams|TelemetryDestinationTracesParamsShape|null $traces The traces settings to change. Omitted settings keep their stored values.
     *
     * `null` sets every traces setting to its create default.
     * @param TelemetryDestinationWorkspacesParamsShape $workspaces The new workspace scope, in the same form as on create. The field can't be `null`.
     *
     * The API refuses an update that changes the type or sends `workspace_ids` while the destination's list has more than 750 workspaces.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $destinationID,
        ?string $displayName = null,
        ?string $endpointURL = null,
        ?array $headers = null,
        TelemetryDestinationStateEnabledParams|array|TelemetryDestinationStateDisabledParams|null $state = null,
        TelemetryDestinationTracesParams|array|null $traces = null,
        TelemetryDestinationWorkspacesAllParams|array|TelemetryDestinationWorkspacesIncludeParams|TelemetryDestinationWorkspacesExcludeParams|null $workspaces = null,
        RequestOptions|array|null $requestOptions = null,
    ): TelemetryDestination {
        $params = Util::removeNulls(
            [
                'displayName' => $displayName,
                'endpointURL' => $endpointURL,
                'headers' => $headers,
                'state' => $state,
                'traces' => $traces,
                'workspaces' => $workspaces,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($destinationID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List the organization's destinations, newest first, optionally only those that cover given workspaces.
     *
     * See the [OpenTelemetry export guide](https://platform.claude.com/docs/en/manage-claude/opentelemetry/api) to learn more about destinations.
     *
     * @param int $limit Number of destinations to return per page, between 1 and 1,000. Defaults to 20.
     * @param string $page Opaque cursor from a previous response's `next_page`. Leave it out to get the first page.
     * @param list<string> $workspaceIDs Return only the destinations that cover at least one of these workspaces (`wrkspc_...`).
     *
     * Send at most 100 IDs, as `workspace_ids[]`. A destination covers a workspace when its `workspaces.type` is `all`, when its `include` list has the workspace, or when its `exclude` list doesn't have it. Destinations in either state can match. An ID that isn't the ID of one of the organization's workspaces doesn't match any destination, not even one whose type is `all`.
     * @param RequestOpts|null $requestOptions
     *
     * @return PageCursor<TelemetryDestination>
     *
     * @throws APIException
     */
    public function list(
        ?int $limit = null,
        ?string $page = null,
        ?array $workspaceIDs = null,
        RequestOptions|array|null $requestOptions = null,
    ): PageCursor {
        $params = Util::removeNulls(
            [
                'limit' => $limit,
                'page' => $page,
                'workspaceIDs' => $workspaceIDs,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Delete a destination and its workspace list.
     *
     * The API stops sending spans to the destination. The spans of the workspaces it covered still go to the other destinations that cover them. A deleted destination can't be read, listed, or restored.
     *
     * See the [OpenTelemetry export guide](https://platform.claude.com/docs/en/manage-claude/opentelemetry/api#delivery-and-health) to learn more about managing a destination.
     *
     * @param string $destinationID ID of the destination (`tdst_...`).
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function delete(
        string $destinationID,
        RequestOptions|array|null $requestOptions = null,
    ): DeletedTelemetryDestination {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($destinationID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Send one test span, named `anthropic.test`, to the destination with its registered headers, once and without retries, and report the destination's answer. The response is 200 whether or not the destination answered with a 2xx status: its `result` has the type `success`, or the type `failure` and the reason in `error`. The destination's configuration, `state` and `delivery_health` do not change. A disabled destination can be tested too. Wait 10 seconds between tests of one destination; a request that comes sooner may be answered with status 429.
     *
     * @param string $destinationID ID of the destination to test (starts with `tdst_`).
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function test(
        string $destinationID,
        RequestOptions|array|null $requestOptions = null,
    ): TelemetryDestinationTestResponse {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->test($destinationID, requestOptions: $requestOptions);

        return $response->parse();
    }
}
