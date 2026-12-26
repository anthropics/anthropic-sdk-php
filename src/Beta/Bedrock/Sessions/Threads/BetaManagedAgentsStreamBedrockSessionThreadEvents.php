<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Threads;

use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockAgentMCPElicitationEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockAgentMCPToolResultEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockAgentToolResultEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockSessionErrorEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserCustomToolResultEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserDefineOutcomeEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserInterruptEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserMCPElicitationResponseEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserMessageEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserToolConfirmationEvent;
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
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * Server-sent event in a single thread's stream.
 *
 * @phpstan-import-type BetaManagedAgentsBedrockUserMessageEventShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserMessageEvent
 * @phpstan-import-type BetaManagedAgentsBedrockUserInterruptEventShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserInterruptEvent
 * @phpstan-import-type BetaManagedAgentsBedrockUserToolConfirmationEventShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserToolConfirmationEvent
 * @phpstan-import-type BetaManagedAgentsBedrockUserCustomToolResultEventShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserCustomToolResultEvent
 * @phpstan-import-type BetaManagedAgentsBedrockUserDefineOutcomeEventShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserDefineOutcomeEvent
 * @phpstan-import-type BetaManagedAgentsUserToolResultEventShape from \Anthropic\Beta\Sessions\BetaManagedAgentsUserToolResultEvent
 * @phpstan-import-type ManagedAgentsBedrockSystemMessageEventShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSystemMessageEvent
 * @phpstan-import-type ManagedAgentsAgentCustomToolUseEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentCustomToolUseEvent
 * @phpstan-import-type ManagedAgentsAgentMessageEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentMessageEvent
 * @phpstan-import-type ManagedAgentsAgentThinkingEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentThinkingEvent
 * @phpstan-import-type ManagedAgentsAgentMCPToolUseEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentMCPToolUseEvent
 * @phpstan-import-type BetaManagedAgentsBedrockAgentMCPToolResultEventShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockAgentMCPToolResultEvent
 * @phpstan-import-type ManagedAgentsAgentToolUseEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentToolUseEvent
 * @phpstan-import-type BetaManagedAgentsBedrockAgentToolResultEventShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockAgentToolResultEvent
 * @phpstan-import-type ManagedAgentsAgentThreadMessageReceivedEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentThreadMessageReceivedEvent
 * @phpstan-import-type ManagedAgentsAgentThreadMessageSentEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentThreadMessageSentEvent
 * @phpstan-import-type ManagedAgentsAgentThreadContextCompactedEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentThreadContextCompactedEvent
 * @phpstan-import-type BetaManagedAgentsBedrockSessionErrorEventShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockSessionErrorEvent
 * @phpstan-import-type ManagedAgentsSessionStatusRescheduledEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSessionStatusRescheduledEvent
 * @phpstan-import-type ManagedAgentsSessionStatusRunningEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSessionStatusRunningEvent
 * @phpstan-import-type ManagedAgentsSessionStatusIdleEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSessionStatusIdleEvent
 * @phpstan-import-type ManagedAgentsSessionStatusTerminatedEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSessionStatusTerminatedEvent
 * @phpstan-import-type ManagedAgentsSessionThreadCreatedEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSessionThreadCreatedEvent
 * @phpstan-import-type ManagedAgentsSessionThreadStatusRunningEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSessionThreadStatusRunningEvent
 * @phpstan-import-type ManagedAgentsSessionThreadStatusIdleEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSessionThreadStatusIdleEvent
 * @phpstan-import-type ManagedAgentsSessionThreadStatusTerminatedEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSessionThreadStatusTerminatedEvent
 * @phpstan-import-type ManagedAgentsSessionThreadStatusRescheduledEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSessionThreadStatusRescheduledEvent
 * @phpstan-import-type ManagedAgentsBedrockSessionUpdatedEventShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionUpdatedEvent
 * @phpstan-import-type ManagedAgentsSessionDeletedEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSessionDeletedEvent
 * @phpstan-import-type BetaManagedAgentsSessionUsageEventShape from \Anthropic\Beta\Sessions\BetaManagedAgentsSessionUsageEvent
 * @phpstan-import-type BetaManagedAgentsBedrockAgentMCPElicitationEventShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockAgentMCPElicitationEvent
 * @phpstan-import-type BetaManagedAgentsBedrockUserMCPElicitationResponseEventShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserMCPElicitationResponseEvent
 * @phpstan-import-type ManagedAgentsSpanModelRequestStartEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSpanModelRequestStartEvent
 * @phpstan-import-type ManagedAgentsSpanModelRequestEndEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSpanModelRequestEndEvent
 * @phpstan-import-type ManagedAgentsSpanOutcomeEvaluationStartEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSpanOutcomeEvaluationStartEvent
 * @phpstan-import-type ManagedAgentsSpanOutcomeEvaluationOngoingEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSpanOutcomeEvaluationOngoingEvent
 * @phpstan-import-type ManagedAgentsSpanOutcomeEvaluationEndEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSpanOutcomeEvaluationEndEvent
 * @phpstan-import-type BetaManagedAgentsStartEventShape from \Anthropic\Beta\Sessions\BetaManagedAgentsStartEvent
 * @phpstan-import-type BetaManagedAgentsDeltaEventShape from \Anthropic\Beta\Sessions\BetaManagedAgentsDeltaEvent
 *
 * @phpstan-type BetaManagedAgentsStreamBedrockSessionThreadEventsVariants = BetaManagedAgentsBedrockUserMessageEvent|BetaManagedAgentsBedrockUserInterruptEvent|BetaManagedAgentsBedrockUserToolConfirmationEvent|BetaManagedAgentsBedrockUserCustomToolResultEvent|BetaManagedAgentsBedrockUserDefineOutcomeEvent|BetaManagedAgentsUserToolResultEvent|ManagedAgentsBedrockSystemMessageEvent|ManagedAgentsAgentCustomToolUseEvent|ManagedAgentsAgentMessageEvent|ManagedAgentsAgentThinkingEvent|ManagedAgentsAgentMCPToolUseEvent|BetaManagedAgentsBedrockAgentMCPToolResultEvent|ManagedAgentsAgentToolUseEvent|BetaManagedAgentsBedrockAgentToolResultEvent|ManagedAgentsAgentThreadMessageReceivedEvent|ManagedAgentsAgentThreadMessageSentEvent|ManagedAgentsAgentThreadContextCompactedEvent|BetaManagedAgentsBedrockSessionErrorEvent|ManagedAgentsSessionStatusRescheduledEvent|ManagedAgentsSessionStatusRunningEvent|ManagedAgentsSessionStatusIdleEvent|ManagedAgentsSessionStatusTerminatedEvent|ManagedAgentsSessionThreadCreatedEvent|ManagedAgentsSessionThreadStatusRunningEvent|ManagedAgentsSessionThreadStatusIdleEvent|ManagedAgentsSessionThreadStatusTerminatedEvent|ManagedAgentsSessionThreadStatusRescheduledEvent|ManagedAgentsBedrockSessionUpdatedEvent|ManagedAgentsSessionDeletedEvent|BetaManagedAgentsSessionUsageEvent|BetaManagedAgentsBedrockAgentMCPElicitationEvent|BetaManagedAgentsBedrockUserMCPElicitationResponseEvent|ManagedAgentsSpanModelRequestStartEvent|ManagedAgentsSpanModelRequestEndEvent|ManagedAgentsSpanOutcomeEvaluationStartEvent|ManagedAgentsSpanOutcomeEvaluationOngoingEvent|ManagedAgentsSpanOutcomeEvaluationEndEvent|BetaManagedAgentsStartEvent|BetaManagedAgentsDeltaEvent
 * @phpstan-type BetaManagedAgentsStreamBedrockSessionThreadEventsShape = BetaManagedAgentsStreamBedrockSessionThreadEventsVariants|BetaManagedAgentsBedrockUserMessageEventShape|BetaManagedAgentsBedrockUserInterruptEventShape|BetaManagedAgentsBedrockUserToolConfirmationEventShape|BetaManagedAgentsBedrockUserCustomToolResultEventShape|BetaManagedAgentsBedrockUserDefineOutcomeEventShape|BetaManagedAgentsUserToolResultEventShape|ManagedAgentsBedrockSystemMessageEventShape|ManagedAgentsAgentCustomToolUseEventShape|ManagedAgentsAgentMessageEventShape|ManagedAgentsAgentThinkingEventShape|ManagedAgentsAgentMCPToolUseEventShape|BetaManagedAgentsBedrockAgentMCPToolResultEventShape|ManagedAgentsAgentToolUseEventShape|BetaManagedAgentsBedrockAgentToolResultEventShape|ManagedAgentsAgentThreadMessageReceivedEventShape|ManagedAgentsAgentThreadMessageSentEventShape|ManagedAgentsAgentThreadContextCompactedEventShape|BetaManagedAgentsBedrockSessionErrorEventShape|ManagedAgentsSessionStatusRescheduledEventShape|ManagedAgentsSessionStatusRunningEventShape|ManagedAgentsSessionStatusIdleEventShape|ManagedAgentsSessionStatusTerminatedEventShape|ManagedAgentsSessionThreadCreatedEventShape|ManagedAgentsSessionThreadStatusRunningEventShape|ManagedAgentsSessionThreadStatusIdleEventShape|ManagedAgentsSessionThreadStatusTerminatedEventShape|ManagedAgentsSessionThreadStatusRescheduledEventShape|ManagedAgentsBedrockSessionUpdatedEventShape|ManagedAgentsSessionDeletedEventShape|BetaManagedAgentsSessionUsageEventShape|BetaManagedAgentsBedrockAgentMCPElicitationEventShape|BetaManagedAgentsBedrockUserMCPElicitationResponseEventShape|ManagedAgentsSpanModelRequestStartEventShape|ManagedAgentsSpanModelRequestEndEventShape|ManagedAgentsSpanOutcomeEvaluationStartEventShape|ManagedAgentsSpanOutcomeEvaluationOngoingEventShape|ManagedAgentsSpanOutcomeEvaluationEndEventShape|BetaManagedAgentsStartEventShape|BetaManagedAgentsDeltaEventShape
 */
final class BetaManagedAgentsStreamBedrockSessionThreadEvents implements ConverterSource
{
    use SdkUnion;

    public static function discriminator(): string
    {
        return 'type';
    }

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [
            'user.message' => BetaManagedAgentsBedrockUserMessageEvent::class,
            'user.interrupt' => BetaManagedAgentsBedrockUserInterruptEvent::class,
            'user.tool_confirmation' => BetaManagedAgentsBedrockUserToolConfirmationEvent::class,
            'user.custom_tool_result' => BetaManagedAgentsBedrockUserCustomToolResultEvent::class,
            'user.define_outcome' => BetaManagedAgentsBedrockUserDefineOutcomeEvent::class,
            'user.tool_result' => BetaManagedAgentsUserToolResultEvent::class,
            'system.message' => ManagedAgentsBedrockSystemMessageEvent::class,
            'agent.custom_tool_use' => ManagedAgentsAgentCustomToolUseEvent::class,
            'agent.message' => ManagedAgentsAgentMessageEvent::class,
            'agent.thinking' => ManagedAgentsAgentThinkingEvent::class,
            'agent.mcp_tool_use' => ManagedAgentsAgentMCPToolUseEvent::class,
            'agent.mcp_tool_result' => BetaManagedAgentsBedrockAgentMCPToolResultEvent::class,
            'agent.tool_use' => ManagedAgentsAgentToolUseEvent::class,
            'agent.tool_result' => BetaManagedAgentsBedrockAgentToolResultEvent::class,
            'agent.thread_message_received' => ManagedAgentsAgentThreadMessageReceivedEvent::class,
            'agent.thread_message_sent' => ManagedAgentsAgentThreadMessageSentEvent::class,
            'agent.thread_context_compacted' => ManagedAgentsAgentThreadContextCompactedEvent::class,
            'session.error' => BetaManagedAgentsBedrockSessionErrorEvent::class,
            'session.status_rescheduled' => ManagedAgentsSessionStatusRescheduledEvent::class,
            'session.status_running' => ManagedAgentsSessionStatusRunningEvent::class,
            'session.status_idle' => ManagedAgentsSessionStatusIdleEvent::class,
            'session.status_terminated' => ManagedAgentsSessionStatusTerminatedEvent::class,
            'session.thread_created' => ManagedAgentsSessionThreadCreatedEvent::class,
            'session.thread_status_running' => ManagedAgentsSessionThreadStatusRunningEvent::class,
            'session.thread_status_idle' => ManagedAgentsSessionThreadStatusIdleEvent::class,
            'session.thread_status_terminated' => ManagedAgentsSessionThreadStatusTerminatedEvent::class,
            'session.thread_status_rescheduled' => ManagedAgentsSessionThreadStatusRescheduledEvent::class,
            'session.updated' => ManagedAgentsBedrockSessionUpdatedEvent::class,
            'session.deleted' => ManagedAgentsSessionDeletedEvent::class,
            'session.usage' => BetaManagedAgentsSessionUsageEvent::class,
            'agent.mcp_elicitation' => BetaManagedAgentsBedrockAgentMCPElicitationEvent::class,
            'user.mcp_elicitation_response' => BetaManagedAgentsBedrockUserMCPElicitationResponseEvent::class,
            'span.model_request_start' => ManagedAgentsSpanModelRequestStartEvent::class,
            'span.model_request_end' => ManagedAgentsSpanModelRequestEndEvent::class,
            'span.outcome_evaluation_start' => ManagedAgentsSpanOutcomeEvaluationStartEvent::class,
            'span.outcome_evaluation_ongoing' => ManagedAgentsSpanOutcomeEvaluationOngoingEvent::class,
            'span.outcome_evaluation_end' => ManagedAgentsSpanOutcomeEvaluationEndEvent::class,
            'event_start' => BetaManagedAgentsStartEvent::class,
            'event_delta' => BetaManagedAgentsDeltaEvent::class,
        ];
    }
}
