<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * An MCP server needs a person to act before it can finish a tool call, for example to sign in or give consent at a link. MCP calls this an elicitation. The person is the one who signed in through an identity provider and created the session: the `person_actor` in the session's `created_by`. The service sends this event only on a session that a person created and whose agent names a gateway that takes the person's token. On any other session, for example one whose `created_by` is a `role_actor`, a tool call whose MCP server asks ends with an error result.
 *
 * Show the request to the person, then send a `user.mcp_elicitation_response` event. Until then, or until a `user.interrupt` reaches the thread, the call waits. Such an interrupt ends the tool call with an error result, and the service applies no answer after it. The wait has no default answer and no time limit, but you can answer only while the session accepts events: a terminated or archived session accepts none. If the person needs a new link, send `accept`. A new link comes only if the MCP server asks again.
 *
 * Act on this event when it arrives. Do not wait for `session.status_idle`, which comes only when every thread is idle. The `session.thread_status_idle` event of the waiting thread has `stop_reason.type` `requires_action`, and its `stop_reason.event_ids` holds this event's id.
 *
 * @phpstan-import-type BetaManagedAgentsBedrockMCPElicitationURLRequestShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockMCPElicitationURLRequest
 *
 * @phpstan-type BetaManagedAgentsBedrockAgentMCPElicitationEventShape = array{
 *   id: string,
 *   mcpServerName: string,
 *   mcpToolUseID: string,
 *   processedAt: \DateTimeInterface,
 *   request: BetaManagedAgentsBedrockMCPElicitationURLRequest|BetaManagedAgentsBedrockMCPElicitationURLRequestShape,
 *   sessionThreadID: string|null,
 *   type: 'agent.mcp_elicitation',
 * }
 */
final class BetaManagedAgentsBedrockAgentMCPElicitationEvent implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsBedrockAgentMCPElicitationEventShape> */
    use SdkModel;

    /** @var 'agent.mcp_elicitation' $type */
    #[Required(type: new ConstantOf('agent.mcp_elicitation'))]
    public string $type = 'agent.mcp_elicitation';

    /**
     * Identifier for this event. A child thread's event has two copies, one in each stream, with the same id. A `user.mcp_elicitation_response` names it in `mcp_elicitation_id`.
     */
    #[Required]
    public string $id;

    /**
     * Name of the MCP server that asks. It is the same name as on the `agent.mcp_tool_use` event of the waiting call, and it names an entry of `mcp_servers` on the agent whose thread made the call.
     */
    #[Required('mcp_server_name')]
    public string $mcpServerName;

    /**
     * The id of the `agent.mcp_tool_use` event of the waiting call. That event has the tool's name. If a child thread made the call, that event may be in the child thread's stream and not in the primary thread's stream. On the primary thread's copy of this event, `session_thread_id` names that thread.
     */
    #[Required('mcp_tool_use_id')]
    public string $mcpToolUseID;

    /**
     * Timestamp when this event was processed.
     */
    #[Required('processed_at')]
    public \DateTimeInterface $processedAt;

    /**
     * What the MCP server asks the person to do.
     */
    #[Required]
    public BetaManagedAgentsBedrockMCPElicitationURLRequest $request;

    /**
     * The id of the child thread that made the call. It has a value only on the copy of this event in the primary thread's stream. Null on the child thread's own stream, and when the primary thread made the call. Both copies have the same `id`, so answer once.
     */
    #[Required('session_thread_id')]
    public ?string $sessionThreadID;

    /**
     * `new BetaManagedAgentsBedrockAgentMCPElicitationEvent()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaManagedAgentsBedrockAgentMCPElicitationEvent::with(
     *   id: ...,
     *   mcpServerName: ...,
     *   mcpToolUseID: ...,
     *   processedAt: ...,
     *   request: ...,
     *   sessionThreadID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaManagedAgentsBedrockAgentMCPElicitationEvent())
     *   ->withID(...)
     *   ->withMCPServerName(...)
     *   ->withMCPToolUseID(...)
     *   ->withProcessedAt(...)
     *   ->withRequest(...)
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
     * @param BetaManagedAgentsBedrockMCPElicitationURLRequest|BetaManagedAgentsBedrockMCPElicitationURLRequestShape $request
     */
    public static function with(
        string $id,
        string $mcpServerName,
        string $mcpToolUseID,
        \DateTimeInterface $processedAt,
        BetaManagedAgentsBedrockMCPElicitationURLRequest|array $request,
        ?string $sessionThreadID,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['mcpServerName'] = $mcpServerName;
        $self['mcpToolUseID'] = $mcpToolUseID;
        $self['processedAt'] = $processedAt;
        $self['request'] = $request;
        $self['sessionThreadID'] = $sessionThreadID;

        return $self;
    }

    /**
     * Identifier for this event. A child thread's event has two copies, one in each stream, with the same id. A `user.mcp_elicitation_response` names it in `mcp_elicitation_id`.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Name of the MCP server that asks. It is the same name as on the `agent.mcp_tool_use` event of the waiting call, and it names an entry of `mcp_servers` on the agent whose thread made the call.
     */
    public function withMCPServerName(string $mcpServerName): self
    {
        $self = clone $this;
        $self['mcpServerName'] = $mcpServerName;

        return $self;
    }

    /**
     * The id of the `agent.mcp_tool_use` event of the waiting call. That event has the tool's name. If a child thread made the call, that event may be in the child thread's stream and not in the primary thread's stream. On the primary thread's copy of this event, `session_thread_id` names that thread.
     */
    public function withMCPToolUseID(string $mcpToolUseID): self
    {
        $self = clone $this;
        $self['mcpToolUseID'] = $mcpToolUseID;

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
     * What the MCP server asks the person to do.
     *
     * @param BetaManagedAgentsBedrockMCPElicitationURLRequest|BetaManagedAgentsBedrockMCPElicitationURLRequestShape $request
     */
    public function withRequest(
        BetaManagedAgentsBedrockMCPElicitationURLRequest|array $request
    ): self {
        $self = clone $this;
        $self['request'] = $request;

        return $self;
    }

    /**
     * The id of the child thread that made the call. It has a value only on the copy of this event in the primary thread's stream. Null on the child thread's own stream, and when the primary thread made the call. Both copies have the same `id`, so answer once.
     */
    public function withSessionThreadID(?string $sessionThreadID): self
    {
        $self = clone $this;
        $self['sessionThreadID'] = $sessionThreadID;

        return $self;
    }

    /**
     * @param 'agent.mcp_elicitation' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
