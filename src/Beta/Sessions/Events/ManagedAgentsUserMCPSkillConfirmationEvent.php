<?php

declare(strict_types=1);

namespace Anthropic\Beta\Sessions\Events;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * An event that approves or denies the agent's pending request to read a skill from an MCP server.
 *
 * @phpstan-import-type ManagedAgentsMCPSkillDecisionShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsMCPSkillDecision
 * @phpstan-import-type ManagedAgentsMCPSkillDecisionVariants from \Anthropic\Beta\Sessions\Events\ManagedAgentsMCPSkillDecision
 *
 * @phpstan-type ManagedAgentsUserMCPSkillConfirmationEventShape = array{
 *   id: string,
 *   decision: ManagedAgentsMCPSkillDecisionShape,
 *   mcpSkillReadID: string,
 *   processedAt: \DateTimeInterface|null,
 *   sessionThreadID: string|null,
 *   type: 'user.mcp_skill_confirmation',
 * }
 */
final class ManagedAgentsUserMCPSkillConfirmationEvent implements BaseModel
{
    /** @use SdkModel<ManagedAgentsUserMCPSkillConfirmationEventShape> */
    use SdkModel;

    /** @var 'user.mcp_skill_confirmation' $type */
    #[Required(type: new ConstantOf('user.mcp_skill_confirmation'))]
    public string $type = 'user.mcp_skill_confirmation';

    /**
     * Unique identifier for this event.
     */
    #[Required]
    public string $id;

    /**
     * Whether the read was allowed or denied.
     *
     * @var ManagedAgentsMCPSkillDecisionVariants $decision
     */
    #[Required(union: ManagedAgentsMCPSkillDecision::class)]
    public ManagedAgentsMCPSkillDecisionAllow|ManagedAgentsMCPSkillDecisionDeny $decision;

    /**
     * The id of the `agent.mcp_skill_read` event this confirmation answers. That event has `evaluated_permission` `ask`.
     */
    #[Required('mcp_skill_read_id')]
    public string $mcpSkillReadID;

    /**
     * Timestamp when the confirmation was processed. Null while it is queued.
     */
    #[Required('processed_at')]
    public ?\DateTimeInterface $processedAt;

    /**
     * The subagent thread this confirmation was routed to. Null when it was routed to the primary thread.
     */
    #[Required('session_thread_id')]
    public ?string $sessionThreadID;

    /**
     * `new ManagedAgentsUserMCPSkillConfirmationEvent()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsUserMCPSkillConfirmationEvent::with(
     *   id: ...,
     *   decision: ...,
     *   mcpSkillReadID: ...,
     *   processedAt: ...,
     *   sessionThreadID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsUserMCPSkillConfirmationEvent())
     *   ->withID(...)
     *   ->withDecision(...)
     *   ->withMCPSkillReadID(...)
     *   ->withProcessedAt(...)
     *   ->withSessionThreadID(...)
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
     * @param ManagedAgentsMCPSkillDecisionShape $decision
     */
    public static function with(
        string $id,
        ManagedAgentsMCPSkillDecisionAllow|array|ManagedAgentsMCPSkillDecisionDeny $decision,
        string $mcpSkillReadID,
        ?\DateTimeInterface $processedAt,
        ?string $sessionThreadID,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['decision'] = $decision;
        $self['mcpSkillReadID'] = $mcpSkillReadID;
        $self['processedAt'] = $processedAt;
        $self['sessionThreadID'] = $sessionThreadID;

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
     * Whether the read was allowed or denied.
     *
     * @param ManagedAgentsMCPSkillDecisionShape $decision
     */
    public function withDecision(
        ManagedAgentsMCPSkillDecisionAllow|array|ManagedAgentsMCPSkillDecisionDeny $decision,
    ): self {
        $self = clone $this;
        $self['decision'] = $decision;

        return $self;
    }

    /**
     * The id of the `agent.mcp_skill_read` event this confirmation answers. That event has `evaluated_permission` `ask`.
     */
    public function withMCPSkillReadID(string $mcpSkillReadID): self
    {
        $self = clone $this;
        $self['mcpSkillReadID'] = $mcpSkillReadID;

        return $self;
    }

    /**
     * Timestamp when the confirmation was processed. Null while it is queued.
     */
    public function withProcessedAt(?\DateTimeInterface $processedAt): self
    {
        $self = clone $this;
        $self['processedAt'] = $processedAt;

        return $self;
    }

    /**
     * The subagent thread this confirmation was routed to. Null when it was routed to the primary thread.
     */
    public function withSessionThreadID(?string $sessionThreadID): self
    {
        $self = clone $this;
        $self['sessionThreadID'] = $sessionThreadID;

        return $self;
    }

    /**
     * @param 'user.mcp_skill_confirmation' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
