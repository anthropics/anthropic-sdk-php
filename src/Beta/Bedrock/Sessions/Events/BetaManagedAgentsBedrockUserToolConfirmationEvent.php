<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsIAMUserActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsPersonActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsRoleActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsRootUserActor;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserToolConfirmationEvent\Result;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A tool confirmation event that approves or denies a pending tool execution.
 *
 * @phpstan-import-type ManagedAgentsCallerIdentityShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity
 * @phpstan-import-type ManagedAgentsCallerIdentityVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity
 *
 * @phpstan-type BetaManagedAgentsBedrockUserToolConfirmationEventShape = array{
 *   id: string,
 *   result: Result|value-of<Result>,
 *   sentBy: ManagedAgentsCallerIdentityShape|null,
 *   toolUseID: string,
 *   type: 'user.tool_confirmation',
 *   denyMessage?: string|null,
 *   processedAt?: \DateTimeInterface|null,
 *   sessionThreadID?: string|null,
 * }
 */
final class BetaManagedAgentsBedrockUserToolConfirmationEvent implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsBedrockUserToolConfirmationEventShape> */
    use SdkModel;

    /** @var 'user.tool_confirmation' $type */
    #[Required(type: new ConstantOf('user.tool_confirmation'))]
    public string $type = 'user.tool_confirmation';

    /**
     * Unique identifier for this event.
     */
    #[Required]
    public string $id;

    /**
     * The confirmation result: 'allow' or 'deny'.
     *
     * @var value-of<Result> $result
     */
    #[Required(enum: Result::class)]
    public string $result;

    /**
     * The caller that sent this event. Null when no sender was recorded.
     *
     * @var ManagedAgentsCallerIdentityVariants|null $sentBy
     */
    #[Required('sent_by', union: ManagedAgentsCallerIdentity::class)]
    public ManagedAgentsPersonActor|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $sentBy;

    /**
     * The id of the `agent.tool_use`, `agent.mcp_tool_use` or `agent.custom_tool_use` event this confirmation answers. That event has `evaluated_permission` `ask`. A `session.status_idle` event's `stop_reason.event_ids` field can also list the id, but that event can come much later, or never.
     */
    #[Required('tool_use_id')]
    public string $toolUseID;

    /**
     * Message providing context for a 'deny' decision.
     */
    #[Optional('deny_message')]
    public ?string $denyMessage;

    /**
     * Timestamp when the confirmation was processed. Omitted while the event is queued.
     */
    #[Optional('processed_at')]
    public ?\DateTimeInterface $processedAt;

    /**
     * Set by the server to the subagent thread this confirmation was routed to. Omitted when it was routed to the primary thread.
     */
    #[Optional('session_thread_id')]
    public ?string $sessionThreadID;

    /**
     * `new BetaManagedAgentsBedrockUserToolConfirmationEvent()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaManagedAgentsBedrockUserToolConfirmationEvent::with(
     *   id: ...,
     *   result: ...,
     *   sentBy: ...,
     *   toolUseID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaManagedAgentsBedrockUserToolConfirmationEvent())
     *   ->withID(...)
     *   ->withResult(...)
     *   ->withSentBy(...)
     *   ->withToolUseID(...)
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
     *
     * @param Result|value-of<Result> $result
     * @param ManagedAgentsCallerIdentityShape|null $sentBy
     */
    public static function with(
        string $id,
        Result|string $result,
        ManagedAgentsPersonActor|array|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $sentBy,
        string $toolUseID,
        ?string $denyMessage = null,
        ?\DateTimeInterface $processedAt = null,
        ?string $sessionThreadID = null,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['result'] = $result;
        $self['sentBy'] = $sentBy;
        $self['toolUseID'] = $toolUseID;

        null !== $denyMessage && $self['denyMessage'] = $denyMessage;
        null !== $processedAt && $self['processedAt'] = $processedAt;
        null !== $sessionThreadID && $self['sessionThreadID'] = $sessionThreadID;

        return $self;
    }

    /**
     * Unique identifier for this event.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * The confirmation result: 'allow' or 'deny'.
     *
     * @param Result|value-of<Result> $result
     */
    public function withResult(Result|string $result): self
    {
        $self = clone $this;
        $self['result'] = $result;

        return $self;
    }

    /**
     * The caller that sent this event. Null when no sender was recorded.
     *
     * @param ManagedAgentsCallerIdentityShape|null $sentBy
     */
    public function withSentBy(
        ManagedAgentsPersonActor|array|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $sentBy,
    ): self {
        $self = clone $this;
        $self['sentBy'] = $sentBy;

        return $self;
    }

    /**
     * The id of the `agent.tool_use`, `agent.mcp_tool_use` or `agent.custom_tool_use` event this confirmation answers. That event has `evaluated_permission` `ask`. A `session.status_idle` event's `stop_reason.event_ids` field can also list the id, but that event can come much later, or never.
     */
    public function withToolUseID(string $toolUseID): self
    {
        $self = clone $this;
        $self['toolUseID'] = $toolUseID;

        return $self;
    }

    /**
     * @param 'user.tool_confirmation' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * Message providing context for a 'deny' decision.
     */
    public function withDenyMessage(string $denyMessage): self
    {
        $self = clone $this;
        $self['denyMessage'] = $denyMessage;

        return $self;
    }

    /**
     * Timestamp when the confirmation was processed. Omitted while the event is queued.
     */
    public function withProcessedAt(\DateTimeInterface $processedAt): self
    {
        $self = clone $this;
        $self['processedAt'] = $processedAt;

        return $self;
    }

    /**
     * Set by the server to the subagent thread this confirmation was routed to. Omitted when it was routed to the primary thread.
     */
    public function withSessionThreadID(string $sessionThreadID): self
    {
        $self = clone $this;
        $self['sessionThreadID'] = $sessionThreadID;

        return $self;
    }
}
