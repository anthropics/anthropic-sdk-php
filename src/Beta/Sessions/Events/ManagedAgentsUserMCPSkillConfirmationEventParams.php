<?php

declare(strict_types=1);

namespace Anthropic\Beta\Sessions\Events;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Parameters for approving or denying a pending request to read a skill. If that request has a `skill_version`, the approval covers every file in that version for this session. The approval expires if the MCP server is removed or its `url` or `skills` field changes. It can also expire once the session has many newer approvals.
 *
 * @phpstan-import-type ManagedAgentsMCPSkillDecisionParamsShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsMCPSkillDecisionParams
 * @phpstan-import-type ManagedAgentsMCPSkillDecisionParamsVariants from \Anthropic\Beta\Sessions\Events\ManagedAgentsMCPSkillDecisionParams
 *
 * @phpstan-type ManagedAgentsUserMCPSkillConfirmationEventParamsShape = array{
 *   decision: ManagedAgentsMCPSkillDecisionParamsShape,
 *   mcpSkillReadID: string,
 *   type: 'user.mcp_skill_confirmation',
 * }
 */
final class ManagedAgentsUserMCPSkillConfirmationEventParams implements BaseModel
{
    /** @use SdkModel<ManagedAgentsUserMCPSkillConfirmationEventParamsShape> */
    use SdkModel;

    /** @var 'user.mcp_skill_confirmation' $type */
    #[Required(type: new ConstantOf('user.mcp_skill_confirmation'))]
    public string $type = 'user.mcp_skill_confirmation';

    /**
     * Whether to allow or deny the read.
     *
     * @var ManagedAgentsMCPSkillDecisionParamsVariants $decision
     */
    #[Required(union: ManagedAgentsMCPSkillDecisionParams::class)]
    public ManagedAgentsMCPSkillDecisionAllowParams|ManagedAgentsMCPSkillDecisionDenyParams $decision;

    /**
     * The id of the `agent.mcp_skill_read` event this confirmation answers. That event has `evaluated_permission` `ask`.
     */
    #[Required('mcp_skill_read_id')]
    public string $mcpSkillReadID;

    /**
     * `new ManagedAgentsUserMCPSkillConfirmationEventParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsUserMCPSkillConfirmationEventParams::with(
     *   decision: ...,
     *   mcpSkillReadID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsUserMCPSkillConfirmationEventParams())
     *   ->withDecision(...)
     *   ->withMCPSkillReadID(...)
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
     * @param ManagedAgentsMCPSkillDecisionParamsShape $decision
     */
    public static function with(
        ManagedAgentsMCPSkillDecisionAllowParams|array|ManagedAgentsMCPSkillDecisionDenyParams $decision,
        string $mcpSkillReadID,
    ): self {
        $self = new self;

        $self['decision'] = $decision;
        $self['mcpSkillReadID'] = $mcpSkillReadID;

        return $self;
    }

    /**
     * Whether to allow or deny the read.
     *
     * @param ManagedAgentsMCPSkillDecisionParamsShape $decision
     */
    public function withDecision(
        ManagedAgentsMCPSkillDecisionAllowParams|array|ManagedAgentsMCPSkillDecisionDenyParams $decision,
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
     * @param 'user.mcp_skill_confirmation' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
