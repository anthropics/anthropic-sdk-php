<?php

declare(strict_types=1);

namespace Anthropic\Organization\TelemetryDestinations\Workspaces;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Add one workspace to a destination's workspace list.
 *
 * Under `include` the workspace's spans start going to the destination. Under `exclude` they stop. A list holds at most 1,000 workspaces.
 *
 * Adding a workspace that is already on the list changes nothing and returns the existing entry. An archived workspace that isn't on the list yet can't be added. A destination whose `workspaces.type` is `all` doesn't have a list, so the API returns 400. To change which workspaces such a destination covers, update its `workspaces`.
 *
 * See the [OpenTelemetry export guide](https://platform.claude.com/docs/en/manage-claude/opentelemetry/api#choose-workspaces-for-a-destination) to learn more about choosing the workspaces of a destination.
 *
 * @see Anthropic\Services\Organization\TelemetryDestinations\WorkspacesService::add()
 *
 * @phpstan-type WorkspaceAddParamsShape = array{destinationID: string}
 */
final class WorkspaceAddParams implements BaseModel
{
    /** @use SdkModel<WorkspaceAddParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * ID of the destination (`tdst_...`).
     */
    #[Required]
    public string $destinationID;

    /**
     * `new WorkspaceAddParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * WorkspaceAddParams::with(destinationID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new WorkspaceAddParams())->withDestinationID(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(string $destinationID): self
    {
        $self = new self;

        $self['destinationID'] = $destinationID;

        return $self;
    }

    /**
     * ID of the destination (`tdst_...`).
     */
    public function withDestinationID(string $destinationID): self
    {
        $self = clone $this;
        $self['destinationID'] = $destinationID;

        return $self;
    }
}
