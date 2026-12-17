<?php

declare(strict_types=1);

namespace Anthropic\Beta\Sessions\Events;

use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Event emitted when the agent calls a custom tool. When `evaluated_permission` is present, act on it as soon as this event arrives, without waiting for `session.status_idle`: on `allow`, run the tool and send `user.custom_tool_result`; on `ask`, send `user.tool_confirmation`; on `deny`, do not run the tool. The session stays `running` while it has other work to do, so an idle event for this call can come much later, or never. When `evaluated_permission` is absent, no decision is shown and the server may have refused the call: run it only once a `session.status_idle` lists its id in `stop_reason.event_ids`, even if that takes a long time or never happens. In either case, the server can close a call before the client answers it, for example at an interrupt: a result for this event's id that the client did not send then appears on the thread that made the call. The call is then over: do not start the tool, stop it if it is running, and send nothing more for this id.
 *
 * @phpstan-import-type ManagedAgentsAgentToolEvaluationShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentToolEvaluation
 * @phpstan-import-type ManagedAgentsAgentToolEvaluationVariants from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentToolEvaluation
 *
 * @phpstan-type ManagedAgentsAgentCustomToolUseEventShape = array{
 *   id: string,
 *   input: array<string,mixed>,
 *   name: string,
 *   processedAt: \DateTimeInterface,
 *   type: 'agent.custom_tool_use',
 *   evaluatedPermission?: null|ManagedAgentsAgentEvaluatedPermission|value-of<ManagedAgentsAgentEvaluatedPermission>,
 *   evaluation?: ManagedAgentsAgentToolEvaluationShape|null,
 *   sessionThreadID?: string|null,
 * }
 */
final class ManagedAgentsAgentCustomToolUseEvent implements BaseModel
{
    /** @use SdkModel<ManagedAgentsAgentCustomToolUseEventShape> */
    use SdkModel;

    /** @var 'agent.custom_tool_use' $type */
    #[Required(type: new ConstantOf('agent.custom_tool_use'))]
    public string $type = 'agent.custom_tool_use';

    /**
     * Unique identifier for this event.
     */
    #[Required]
    public string $id;

    /**
     * Input parameters for the tool call.
     *
     * @var array<string,mixed> $input
     */
    #[Required(map: 'mixed')]
    public array $input;

    /**
     * Name of the custom tool being called.
     */
    #[Required]
    public string $name;

    /**
     * Timestamp when this tool use was processed.
     */
    #[Required('processed_at')]
    public \DateTimeInterface $processedAt;

    /**
     * The server's permission decision for this call. allow: the call waits for the client to run the tool and send `user.custom_tool_result`. ask: the call waits for a `user.tool_confirmation` naming this event's id; if the client allows the call, it then runs the tool and sends `user.custom_tool_result` for the same id, and no new `agent.custom_tool_use` event comes for it. deny: the call is not for the client to run; the server closes it with an error result itself, and any result the client sends for this id has no effect. Can be absent, for example on events recorded before custom tools carried a permission policy. An absent value is not a decision, and the server may have refused the call: run such a call only once a `session.status_idle` lists its id in `stop_reason.event_ids`. If `evaluated_permission` is present, do not wait for an idle event.
     *
     * @var value-of<ManagedAgentsAgentEvaluatedPermission>|null $evaluatedPermission
     */
    #[Optional(
        'evaluated_permission',
        enum: ManagedAgentsAgentEvaluatedPermission::class,
    )]
    public ?string $evaluatedPermission;

    /**
     * Which resolved permission_policy produced evaluated_permission: always_allow, always_ask, or auto (with the server's per-invocation judgement). Absent when evaluated_permission is absent, and when the server refused the call before any policy applied (for example, the tool was removed from the session); such a refusal has evaluated_permission deny.
     *
     * @var ManagedAgentsAgentToolEvaluationVariants|null $evaluation
     */
    #[Optional(union: ManagedAgentsAgentToolEvaluation::class)]
    public ManagedAgentsAgentToolEvaluationAlwaysAllow|ManagedAgentsAgentToolEvaluationAlwaysAsk|ManagedAgentsAgentToolEvaluationAuto|ManagedAgentsAgentToolEvaluationPreviouslyConfirmed|ManagedAgentsAgentToolEvaluationAskOnce|null $evaluation;

    /**
     * When set, this event was cross-posted from a subagent's thread to surface its custom tool use on the primary thread's stream. Empty on the thread's own events. Informational only: the server routes the matching `user.custom_tool_result` by `custom_tool_use_id`, so clients do not send it back.
     */
    #[Optional('session_thread_id', nullable: true)]
    public ?string $sessionThreadID;

    /**
     * `new ManagedAgentsAgentCustomToolUseEvent()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsAgentCustomToolUseEvent::with(
     *   id: ...,
     *   input: ...,
     *   name: ...,
     *   processedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsAgentCustomToolUseEvent())
     *   ->withID(...)
     *   ->withInput(...)
     *   ->withName(...)
     *   ->withProcessedAt(...)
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
     * @param array<string,mixed> $input
     * @param ManagedAgentsAgentEvaluatedPermission|value-of<ManagedAgentsAgentEvaluatedPermission>|null $evaluatedPermission
     * @param ManagedAgentsAgentToolEvaluationShape|null $evaluation
     */
    public static function with(
        string $id,
        array $input,
        string $name,
        \DateTimeInterface $processedAt,
        ManagedAgentsAgentEvaluatedPermission|string|null $evaluatedPermission = null,
        ManagedAgentsAgentToolEvaluationAlwaysAllow|array|ManagedAgentsAgentToolEvaluationAlwaysAsk|ManagedAgentsAgentToolEvaluationAuto|ManagedAgentsAgentToolEvaluationPreviouslyConfirmed|ManagedAgentsAgentToolEvaluationAskOnce|null $evaluation = null,
        ?string $sessionThreadID = null,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['input'] = $input;
        $self['name'] = $name;
        $self['processedAt'] = $processedAt;

        null !== $evaluatedPermission && $self['evaluatedPermission'] = $evaluatedPermission;
        null !== $evaluation && $self['evaluation'] = $evaluation;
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
     * Input parameters for the tool call.
     *
     * @param array<string,mixed> $input
     */
    public function withInput(array $input): self
    {
        $self = clone $this;
        $self['input'] = $input;

        return $self;
    }

    /**
     * Name of the custom tool being called.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Timestamp when this tool use was processed.
     */
    public function withProcessedAt(\DateTimeInterface $processedAt): self
    {
        $self = clone $this;
        $self['processedAt'] = $processedAt;

        return $self;
    }

    /**
     * @param 'agent.custom_tool_use' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * The server's permission decision for this call. allow: the call waits for the client to run the tool and send `user.custom_tool_result`. ask: the call waits for a `user.tool_confirmation` naming this event's id; if the client allows the call, it then runs the tool and sends `user.custom_tool_result` for the same id, and no new `agent.custom_tool_use` event comes for it. deny: the call is not for the client to run; the server closes it with an error result itself, and any result the client sends for this id has no effect. Can be absent, for example on events recorded before custom tools carried a permission policy. An absent value is not a decision, and the server may have refused the call: run such a call only once a `session.status_idle` lists its id in `stop_reason.event_ids`. If `evaluated_permission` is present, do not wait for an idle event.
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
     * Which resolved permission_policy produced evaluated_permission: always_allow, always_ask, or auto (with the server's per-invocation judgement). Absent when evaluated_permission is absent, and when the server refused the call before any policy applied (for example, the tool was removed from the session); such a refusal has evaluated_permission deny.
     *
     * @param ManagedAgentsAgentToolEvaluationShape $evaluation
     */
    public function withEvaluation(
        ManagedAgentsAgentToolEvaluationAlwaysAllow|array|ManagedAgentsAgentToolEvaluationAlwaysAsk|ManagedAgentsAgentToolEvaluationAuto|ManagedAgentsAgentToolEvaluationPreviouslyConfirmed|ManagedAgentsAgentToolEvaluationAskOnce $evaluation,
    ): self {
        $self = clone $this;
        $self['evaluation'] = $evaluation;

        return $self;
    }

    /**
     * When set, this event was cross-posted from a subagent's thread to surface its custom tool use on the primary thread's stream. Empty on the thread's own events. Informational only: the server routes the matching `user.custom_tool_result` by `custom_tool_use_id`, so clients do not send it back.
     */
    public function withSessionThreadID(?string $sessionThreadID): self
    {
        $self = clone $this;
        $self['sessionThreadID'] = $sessionThreadID;

        return $self;
    }
}
