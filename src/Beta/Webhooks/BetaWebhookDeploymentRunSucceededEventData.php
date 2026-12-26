<?php

declare(strict_types=1);

namespace Anthropic\Beta\Webhooks;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-type BetaWebhookDeploymentRunSucceededEventDataShape = array{
 *   id: string,
 *   deploymentRunID: string,
 *   organizationID: string,
 *   type: 'deployment_run.succeeded',
 *   workspaceID: string,
 * }
 */
final class BetaWebhookDeploymentRunSucceededEventData implements BaseModel
{
    /** @use SdkModel<BetaWebhookDeploymentRunSucceededEventDataShape> */
    use SdkModel;

    /** @var 'deployment_run.succeeded' $type */
    #[Required(type: new ConstantOf('deployment_run.succeeded'))]
    public string $type = 'deployment_run.succeeded';

    /**
     * @deprecated Use the field named for the event's resource instead, such as `session_id` on a session event.
     *
     * ID of the resource named by the prefix of `type`.
     */
    #[Required]
    public string $id;

    /**
     * ID of the deployment run that triggered the event.
     */
    #[Required('deployment_run_id')]
    public string $deploymentRunID;

    #[Required('organization_id')]
    public string $organizationID;

    #[Required('workspace_id')]
    public string $workspaceID;

    /**
     * `new BetaWebhookDeploymentRunSucceededEventData()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaWebhookDeploymentRunSucceededEventData::with(
     *   id: ...,
     *   deploymentRunID: ...,
     *   organizationID: ...,
     *   workspaceID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaWebhookDeploymentRunSucceededEventData())
     *   ->withID(...)
     *   ->withDeploymentRunID(...)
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
        string $deploymentRunID,
        string $organizationID,
        string $workspaceID,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['deploymentRunID'] = $deploymentRunID;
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
     * ID of the deployment run that triggered the event.
     */
    public function withDeploymentRunID(string $deploymentRunID): self
    {
        $self = clone $this;
        $self['deploymentRunID'] = $deploymentRunID;

        return $self;
    }

    public function withOrganizationID(string $organizationID): self
    {
        $self = clone $this;
        $self['organizationID'] = $organizationID;

        return $self;
    }

    /**
     * @param 'deployment_run.succeeded' $type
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
