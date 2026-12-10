<?php

declare(strict_types=1);

namespace Anthropic\Beta\Webhooks;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-type BetaWebhookEnvironmentArchivedEventDataShape = array{
 *   id: string,
 *   environmentID: string,
 *   organizationID: string,
 *   type: 'environment.archived',
 *   workspaceID: string,
 * }
 */
final class BetaWebhookEnvironmentArchivedEventData implements BaseModel
{
    /** @use SdkModel<BetaWebhookEnvironmentArchivedEventDataShape> */
    use SdkModel;

    /** @var 'environment.archived' $type */
    #[Required(type: new ConstantOf('environment.archived'))]
    public string $type = 'environment.archived';

    /**
     * @deprecated Use the field named for the event's resource instead, such as `session_id` on a session event.
     *
     * ID of the resource named by the prefix of `type`.
     */
    #[Required]
    public string $id;

    /**
     * ID of the environment that triggered the event.
     */
    #[Required('environment_id')]
    public string $environmentID;

    #[Required('organization_id')]
    public string $organizationID;

    #[Required('workspace_id')]
    public string $workspaceID;

    /**
     * `new BetaWebhookEnvironmentArchivedEventData()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaWebhookEnvironmentArchivedEventData::with(
     *   id: ...,
     *   environmentID: ...,
     *   organizationID: ...,
     *   workspaceID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaWebhookEnvironmentArchivedEventData())
     *   ->withID(...)
     *   ->withEnvironmentID(...)
     *   ->withOrganizationID(...)
     *   ->withWorkspaceID(...)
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
    public static function with(
        string $id,
        string $environmentID,
        string $organizationID,
        string $workspaceID,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['environmentID'] = $environmentID;
        $self['organizationID'] = $organizationID;
        $self['workspaceID'] = $workspaceID;

        return $self;
    }

    /**
     * ID of the resource named by the prefix of `type`.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * ID of the environment that triggered the event.
     */
    public function withEnvironmentID(string $environmentID): self
    {
        $self = clone $this;
        $self['environmentID'] = $environmentID;

        return $self;
    }

    public function withOrganizationID(string $organizationID): self
    {
        $self = clone $this;
        $self['organizationID'] = $organizationID;

        return $self;
    }

    /**
     * @param 'environment.archived' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    public function withWorkspaceID(string $workspaceID): self
    {
        $self = clone $this;
        $self['workspaceID'] = $workspaceID;

        return $self;
    }
}
