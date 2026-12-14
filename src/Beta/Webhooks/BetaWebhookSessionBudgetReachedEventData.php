<?php

declare(strict_types=1);

namespace Anthropic\Beta\Webhooks;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-type BetaWebhookSessionBudgetReachedEventDataShape = array{
 *   id: string,
 *   organizationID: string,
 *   sessionID: string,
 *   type: 'session.budget_reached',
 *   workspaceID: string,
 * }
 */
final class BetaWebhookSessionBudgetReachedEventData implements BaseModel
{
    /** @use SdkModel<BetaWebhookSessionBudgetReachedEventDataShape> */
    use SdkModel;

    /** @var 'session.budget_reached' $type */
    #[Required(type: new ConstantOf('session.budget_reached'))]
    public string $type = 'session.budget_reached';

    /**
     * @deprecated Use the field named for the event's resource instead, such as `session_id` on a session event.
     *
     * ID of the resource named by the prefix of `type`.
     */
    #[Required]
    public string $id;

    #[Required('organization_id')]
    public string $organizationID;

    /**
     * ID of the session that triggered the event.
     */
    #[Required('session_id')]
    public string $sessionID;

    #[Required('workspace_id')]
    public string $workspaceID;

    /**
     * `new BetaWebhookSessionBudgetReachedEventData()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaWebhookSessionBudgetReachedEventData::with(
     *   id: ...,
     *   organizationID: ...,
     *   sessionID: ...,
     *   workspaceID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaWebhookSessionBudgetReachedEventData())
     *   ->withID(...)
     *   ->withOrganizationID(...)
     *   ->withSessionID(...)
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
        string $organizationID,
        string $sessionID,
        string $workspaceID,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['organizationID'] = $organizationID;
        $self['sessionID'] = $sessionID;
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

    public function withOrganizationID(string $organizationID): self
    {
        $self = clone $this;
        $self['organizationID'] = $organizationID;

        return $self;
    }

    /**
     * ID of the session that triggered the event.
     */
    public function withSessionID(string $sessionID): self
    {
        $self = clone $this;
        $self['sessionID'] = $sessionID;

        return $self;
    }

    /**
     * @param 'session.budget_reached' $type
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
