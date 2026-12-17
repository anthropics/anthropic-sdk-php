<?php

declare(strict_types=1);

namespace Anthropic\Beta\Sessions\Events;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Event emitted when the agent asks to read one file of a skill from an MCP server.
 *
 * @phpstan-import-type ManagedAgentsAgentToolEvaluationShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentToolEvaluation
 * @phpstan-import-type ManagedAgentsAgentToolEvaluationVariants from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentToolEvaluation
 *
 * @phpstan-type ManagedAgentsAgentMCPSkillReadEventShape = array{
 *   id: string,
 *   evaluatedPermission: ManagedAgentsAgentEvaluatedPermission|value-of<ManagedAgentsAgentEvaluatedPermission>,
 *   evaluation: ManagedAgentsAgentToolEvaluationShape|null,
 *   mcpServerName: string,
 *   path: string,
 *   processedAt: \DateTimeInterface,
 *   sessionThreadID: string|null,
 *   skillDescription: string|null,
 *   skillName: string|null,
 *   skillURI: string,
 *   skillVersion: string|null,
 *   type: 'agent.mcp_skill_read',
 * }
 */
final class ManagedAgentsAgentMCPSkillReadEvent implements BaseModel
{
    /** @use SdkModel<ManagedAgentsAgentMCPSkillReadEventShape> */
    use SdkModel;

    /** @var 'agent.mcp_skill_read' $type */
    #[Required(type: new ConstantOf('agent.mcp_skill_read'))]
    public string $type = 'agent.mcp_skill_read';

    /**
     * Unique identifier for this event.
     */
    #[Required]
    public string $id;

    /**
     * The result of the permission check for this read. If the result is `ask`, the agent will wait for a `user.mcp_skill_confirmation` event.
     *
     * @var value-of<ManagedAgentsAgentEvaluatedPermission> $evaluatedPermission
     */
    #[Required(
        'evaluated_permission',
        enum: ManagedAgentsAgentEvaluatedPermission::class,
    )]
    public string $evaluatedPermission;

    /**
     * The permission policy or earlier confirmation that produced `evaluated_permission`. Null when the read was denied before any policy applied.
     *
     * @var ManagedAgentsAgentToolEvaluationVariants|null $evaluation
     */
    #[Required(union: ManagedAgentsAgentToolEvaluation::class)]
    public ManagedAgentsAgentToolEvaluationAlwaysAllow|ManagedAgentsAgentToolEvaluationAlwaysAsk|ManagedAgentsAgentToolEvaluationAuto|ManagedAgentsAgentToolEvaluationPreviouslyConfirmed|ManagedAgentsAgentToolEvaluationAskOnce|null $evaluation;

    /**
     * Name of the MCP server providing the skill.
     */
    #[Required('mcp_server_name')]
    public string $mcpServerName;

    /**
     * Path of the file to read, relative to the directory that contains `SKILL.md`. The file can be `SKILL.md` itself or a supporting file.
     */
    #[Required]
    public string $path;

    /**
     * Timestamp when this event was processed.
     */
    #[Required('processed_at')]
    public \DateTimeInterface $processedAt;

    /**
     * The subagent's thread, when this event was cross-posted to the primary thread's stream to ask for confirmation. Null on a thread's own events.
     */
    #[Required('session_thread_id')]
    public ?string $sessionThreadID;

    /**
     * Skill description provided by the MCP server. This field is null if the server hasn't listed the skill.
     */
    #[Required('skill_description')]
    public ?string $skillDescription;

    /**
     * Skill name provided by the MCP server. Multiple skills can have the same name. This field is null if the server hasn't listed the skill.
     */
    #[Required('skill_name')]
    public ?string $skillName;

    /**
     * URI of the skill's `SKILL.md`, which identifies the skill on its server.
     */
    #[Required('skill_uri')]
    public string $skillURI;

    /**
     * Opaque value that changes when any file in the skill changes. The agent will only receive content from this version. This field is null if the version isn't known yet, such as when the MCP server hasn't listed the skill.
     */
    #[Required('skill_version')]
    public ?string $skillVersion;

    /**
     * `new ManagedAgentsAgentMCPSkillReadEvent()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsAgentMCPSkillReadEvent::with(
     *   id: ...,
     *   evaluatedPermission: ...,
     *   evaluation: ...,
     *   mcpServerName: ...,
     *   path: ...,
     *   processedAt: ...,
     *   sessionThreadID: ...,
     *   skillDescription: ...,
     *   skillName: ...,
     *   skillURI: ...,
     *   skillVersion: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsAgentMCPSkillReadEvent())
     *   ->withID(...)
     *   ->withEvaluatedPermission(...)
     *   ->withEvaluation(...)
     *   ->withMCPServerName(...)
     *   ->withPath(...)
     *   ->withProcessedAt(...)
     *   ->withSessionThreadID(...)
     *   ->withSkillDescription(...)
     *   ->withSkillName(...)
     *   ->withSkillURI(...)
     *   ->withSkillVersion(...)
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
     * @param ManagedAgentsAgentEvaluatedPermission|value-of<ManagedAgentsAgentEvaluatedPermission> $evaluatedPermission
     * @param ManagedAgentsAgentToolEvaluationShape|null $evaluation
     */
    public static function with(
        string $id,
        ManagedAgentsAgentEvaluatedPermission|string $evaluatedPermission,
        ManagedAgentsAgentToolEvaluationAlwaysAllow|array|ManagedAgentsAgentToolEvaluationAlwaysAsk|ManagedAgentsAgentToolEvaluationAuto|ManagedAgentsAgentToolEvaluationPreviouslyConfirmed|ManagedAgentsAgentToolEvaluationAskOnce|null $evaluation,
        string $mcpServerName,
        string $path,
        \DateTimeInterface $processedAt,
        ?string $sessionThreadID,
        ?string $skillDescription,
        ?string $skillName,
        string $skillURI,
        ?string $skillVersion,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['evaluatedPermission'] = $evaluatedPermission;
        $self['evaluation'] = $evaluation;
        $self['mcpServerName'] = $mcpServerName;
        $self['path'] = $path;
        $self['processedAt'] = $processedAt;
        $self['sessionThreadID'] = $sessionThreadID;
        $self['skillDescription'] = $skillDescription;
        $self['skillName'] = $skillName;
        $self['skillURI'] = $skillURI;
        $self['skillVersion'] = $skillVersion;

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
     * The result of the permission check for this read. If the result is `ask`, the agent will wait for a `user.mcp_skill_confirmation` event.
     *
     * @param ManagedAgentsAgentEvaluatedPermission|value-of<ManagedAgentsAgentEvaluatedPermission> $evaluatedPermission
     */
    public function withEvaluatedPermission(
        ManagedAgentsAgentEvaluatedPermission|string $evaluatedPermission
    ): self {
        $self = clone $this;
        $self['evaluatedPermission'] = $evaluatedPermission;

        return $self;
    }

    /**
     * The permission policy or earlier confirmation that produced `evaluated_permission`. Null when the read was denied before any policy applied.
     *
     * @param ManagedAgentsAgentToolEvaluationShape|null $evaluation
     */
    public function withEvaluation(
        ManagedAgentsAgentToolEvaluationAlwaysAllow|array|ManagedAgentsAgentToolEvaluationAlwaysAsk|ManagedAgentsAgentToolEvaluationAuto|ManagedAgentsAgentToolEvaluationPreviouslyConfirmed|ManagedAgentsAgentToolEvaluationAskOnce|null $evaluation,
    ): self {
        $self = clone $this;
        $self['evaluation'] = $evaluation;

        return $self;
    }

    /**
     * Name of the MCP server providing the skill.
     */
    public function withMCPServerName(string $mcpServerName): self
    {
        $self = clone $this;
        $self['mcpServerName'] = $mcpServerName;

        return $self;
    }

    /**
     * Path of the file to read, relative to the directory that contains `SKILL.md`. The file can be `SKILL.md` itself or a supporting file.
     */
    public function withPath(string $path): self
    {
        $self = clone $this;
        $self['path'] = $path;

        return $self;
    }

    /**
     * Timestamp when this event was processed.
     */
    public function withProcessedAt(\DateTimeInterface $processedAt): self
    {
        $self = clone $this;
        $self['processedAt'] = $processedAt;

        return $self;
    }

    /**
     * The subagent's thread, when this event was cross-posted to the primary thread's stream to ask for confirmation. Null on a thread's own events.
     */
    public function withSessionThreadID(?string $sessionThreadID): self
    {
        $self = clone $this;
        $self['sessionThreadID'] = $sessionThreadID;

        return $self;
    }

    /**
     * Skill description provided by the MCP server. This field is null if the server hasn't listed the skill.
     */
    public function withSkillDescription(?string $skillDescription): self
    {
        $self = clone $this;
        $self['skillDescription'] = $skillDescription;

        return $self;
    }

    /**
     * Skill name provided by the MCP server. Multiple skills can have the same name. This field is null if the server hasn't listed the skill.
     */
    public function withSkillName(?string $skillName): self
    {
        $self = clone $this;
        $self['skillName'] = $skillName;

        return $self;
    }

    /**
     * URI of the skill's `SKILL.md`, which identifies the skill on its server.
     */
    public function withSkillURI(string $skillURI): self
    {
        $self = clone $this;
        $self['skillURI'] = $skillURI;

        return $self;
    }

    /**
     * Opaque value that changes when any file in the skill changes. The agent will only receive content from this version. This field is null if the version isn't known yet, such as when the MCP server hasn't listed the skill.
     */
    public function withSkillVersion(?string $skillVersion): self
    {
        $self = clone $this;
        $self['skillVersion'] = $skillVersion;

        return $self;
    }

    /**
     * @param 'agent.mcp_skill_read' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
