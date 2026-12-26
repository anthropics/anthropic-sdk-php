<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Bedrock\Sessions;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\Sessions\Events\BedrockEventListParams\Order;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockAgentMCPElicitationEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockAgentMCPToolResultEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockAgentToolResultEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockSessionErrorEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockSessionEventType;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserCustomToolResultEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserDefineOutcomeEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserInterruptEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserMCPElicitationResponseEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserMessageEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserToolConfirmationEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsSendBedrockSessionEvents;
use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockDeltaType;
use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionUpdatedEvent;
use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSystemMessageEvent;
use Anthropic\Beta\Sessions\BetaManagedAgentsDeltaEvent;
use Anthropic\Beta\Sessions\BetaManagedAgentsSessionUsageEvent;
use Anthropic\Beta\Sessions\BetaManagedAgentsStartEvent;
use Anthropic\Beta\Sessions\BetaManagedAgentsUserToolResultEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsAgentCustomToolUseEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsAgentMCPToolUseEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsAgentMessageEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsAgentThinkingEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsAgentThreadContextCompactedEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsAgentThreadMessageReceivedEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsAgentThreadMessageSentEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsAgentToolUseEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsSessionDeletedEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsSessionStatusIdleEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsSessionStatusRescheduledEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsSessionStatusRunningEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsSessionStatusTerminatedEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsSessionThreadCreatedEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsSessionThreadStatusIdleEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsSessionThreadStatusRescheduledEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsSessionThreadStatusRunningEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsSessionThreadStatusTerminatedEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsSpanModelRequestEndEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsSpanModelRequestStartEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsSpanOutcomeEvaluationEndEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsSpanOutcomeEvaluationOngoingEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsSpanOutcomeEvaluationStartEvent;
use Anthropic\Core\Contracts\BaseStream;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 * @phpstan-import-type BetaManagedAgentsBedrockEventParamsShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockEventParams
 */
interface BedrockEventsContract
{
    /**
     * @api
     *
     * @param string $sessionID Path param: Session ID to list events for.
     * @param \DateTimeInterface $createdAtGt Query param: Return events created after this time (exclusive). Compared against the event's `processed_at` value.
     * @param \DateTimeInterface $createdAtGte Query param: Return events created at or after this time (inclusive). Compared against the event's `processed_at` value.
     * @param \DateTimeInterface $createdAtLt Query param: Return events created before this time (exclusive). Compared against the event's `processed_at` value.
     * @param \DateTimeInterface $createdAtLte Query param: Return events created at or before this time (inclusive). Compared against the event's `processed_at` value.
     * @param int $limit Query param: Maximum results per page. Default 1000, maximum 1000.
     * @param Order|value-of<Order> $order Query param: Sort direction for results, ordered by the event's `processed_at`. Defaults to `asc` (chronological).
     * @param string $page Query param: Opaque pagination cursor from a previous response's `next_page`.
     * @param list<BetaManagedAgentsBedrockSessionEventType|value-of<BetaManagedAgentsBedrockSessionEventType>> $types Query param: Filter by event type. Values match the `type` field on returned events (for example, `user.message` or `agent.tool_use`). Omit to return all event types. If the service does not support MCP elicitation, a request that names `agent.mcp_elicitation` or `user.mcp_elicitation_response` fails with a 400 error. Send the request again without those types.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @return PageCursor<BetaManagedAgentsBedrockUserMessageEvent|BetaManagedAgentsBedrockUserInterruptEvent|BetaManagedAgentsBedrockUserToolConfirmationEvent|BetaManagedAgentsBedrockUserCustomToolResultEvent|BetaManagedAgentsBedrockUserDefineOutcomeEvent|BetaManagedAgentsUserToolResultEvent|ManagedAgentsBedrockSystemMessageEvent|ManagedAgentsAgentCustomToolUseEvent|ManagedAgentsAgentMessageEvent|ManagedAgentsAgentThinkingEvent|ManagedAgentsAgentMCPToolUseEvent|BetaManagedAgentsBedrockAgentMCPToolResultEvent|ManagedAgentsAgentToolUseEvent|BetaManagedAgentsBedrockAgentToolResultEvent|ManagedAgentsAgentThreadMessageReceivedEvent|ManagedAgentsAgentThreadMessageSentEvent|ManagedAgentsAgentThreadContextCompactedEvent|BetaManagedAgentsBedrockSessionErrorEvent|ManagedAgentsSessionStatusRescheduledEvent|ManagedAgentsSessionStatusRunningEvent|ManagedAgentsSessionStatusIdleEvent|ManagedAgentsSessionStatusTerminatedEvent|ManagedAgentsSessionThreadCreatedEvent|ManagedAgentsSessionThreadStatusRunningEvent|ManagedAgentsSessionThreadStatusIdleEvent|ManagedAgentsSessionThreadStatusTerminatedEvent|ManagedAgentsSessionThreadStatusRescheduledEvent|ManagedAgentsBedrockSessionUpdatedEvent|ManagedAgentsSessionDeletedEvent|BetaManagedAgentsSessionUsageEvent|BetaManagedAgentsBedrockAgentMCPElicitationEvent|BetaManagedAgentsBedrockUserMCPElicitationResponseEvent|ManagedAgentsSpanModelRequestStartEvent|ManagedAgentsSpanModelRequestEndEvent|ManagedAgentsSpanOutcomeEvaluationStartEvent|ManagedAgentsSpanOutcomeEvaluationOngoingEvent|ManagedAgentsSpanOutcomeEvaluationEndEvent>
     *
     * @throws APIException
     */
    public function list(
        string $sessionID,
        ?\DateTimeInterface $createdAtGt = null,
        ?\DateTimeInterface $createdAtGte = null,
        ?\DateTimeInterface $createdAtLt = null,
        ?\DateTimeInterface $createdAtLte = null,
        ?int $limit = null,
        Order|string|null $order = null,
        ?string $page = null,
        ?array $types = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): PageCursor;

    /**
     * @api
     *
     * @param string $sessionID Path param: Session ID to send events to.
     * @param list<BetaManagedAgentsBedrockEventParamsShape> $events Body param: Events to send to the `session`, applied in order. Maximum 1000 events.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function send(
        string $sessionID,
        array $events,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): BetaManagedAgentsSendBedrockSessionEvents;

    /**
     * @api
     *
     * @param string $sessionID Path param: Session ID to stream events from.
     * @param list<ManagedAgentsBedrockDeltaType|value-of<ManagedAgentsBedrockDeltaType>> $eventDeltas Query param: When set, this connection also receives streaming deltas (`event_start`, `event_delta`) while an event is being produced, before the event itself arrives. Deltas are best-effort; when the final event is produced it carries the complete content. A model request that ends early (an error or interrupt) produces no final event — its terminal `span.model_request_end` closes the preview. Accepts one or more event types to preview and may be repeated: `agent.message` streams `content_delta` fragments; `agent.thinking` is start-only — a signal that the agent has begun extended thinking, concluded by the `agent.thinking` event itself. Only previews of the requested event types are sent.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseStream<BetaManagedAgentsBedrockUserMessageEvent|BetaManagedAgentsBedrockUserInterruptEvent|BetaManagedAgentsBedrockUserToolConfirmationEvent|BetaManagedAgentsBedrockUserCustomToolResultEvent|BetaManagedAgentsBedrockUserDefineOutcomeEvent|BetaManagedAgentsUserToolResultEvent|ManagedAgentsBedrockSystemMessageEvent|ManagedAgentsAgentCustomToolUseEvent|ManagedAgentsAgentMessageEvent|ManagedAgentsAgentThinkingEvent|ManagedAgentsAgentMCPToolUseEvent|BetaManagedAgentsBedrockAgentMCPToolResultEvent|ManagedAgentsAgentToolUseEvent|BetaManagedAgentsBedrockAgentToolResultEvent|ManagedAgentsAgentThreadMessageReceivedEvent|ManagedAgentsAgentThreadMessageSentEvent|ManagedAgentsAgentThreadContextCompactedEvent|BetaManagedAgentsBedrockSessionErrorEvent|ManagedAgentsSessionStatusRescheduledEvent|ManagedAgentsSessionStatusRunningEvent|ManagedAgentsSessionStatusIdleEvent|ManagedAgentsSessionStatusTerminatedEvent|ManagedAgentsSessionThreadCreatedEvent|ManagedAgentsSessionThreadStatusRunningEvent|ManagedAgentsSessionThreadStatusIdleEvent|ManagedAgentsSessionThreadStatusTerminatedEvent|ManagedAgentsSessionThreadStatusRescheduledEvent|ManagedAgentsBedrockSessionUpdatedEvent|ManagedAgentsSessionDeletedEvent|BetaManagedAgentsSessionUsageEvent|BetaManagedAgentsBedrockAgentMCPElicitationEvent|BetaManagedAgentsBedrockUserMCPElicitationResponseEvent|ManagedAgentsSpanModelRequestStartEvent|ManagedAgentsSpanModelRequestEndEvent|ManagedAgentsSpanOutcomeEvaluationStartEvent|ManagedAgentsSpanOutcomeEvaluationOngoingEvent|ManagedAgentsSpanOutcomeEvaluationEndEvent|BetaManagedAgentsStartEvent|BetaManagedAgentsDeltaEvent>
     *
     * @throws APIException
     */
    public function streamStream(
        string $sessionID,
        ?array $eventDeltas = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): BaseStream;
}
