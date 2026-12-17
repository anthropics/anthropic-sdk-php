<?php

declare(strict_types=1);

namespace Anthropic\Beta\Sessions\Threads;

use Anthropic\Beta\Sessions\BetaManagedAgentsDeltaEvent;
use Anthropic\Beta\Sessions\BetaManagedAgentsSessionUpdatedEvent;
use Anthropic\Beta\Sessions\BetaManagedAgentsSessionUsageEvent;
use Anthropic\Beta\Sessions\BetaManagedAgentsStartEvent;
use Anthropic\Beta\Sessions\BetaManagedAgentsSystemMessageEvent;
use Anthropic\Beta\Sessions\BetaManagedAgentsUserToolResultEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsAgentCustomToolUseEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsAgentMCPSkillReadEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsAgentMCPSkillReadResultEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsAgentMCPToolResultEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsAgentMCPToolUseEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsAgentMessageEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsAgentThinkingEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsAgentThreadContextCompactedEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsAgentThreadMessageReceivedEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsAgentThreadMessageSentEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsAgentToolResultEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsAgentToolUseEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsSessionDeletedEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsSessionErrorEvent;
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
use Anthropic\Beta\Sessions\Events\ManagedAgentsUserCustomToolResultEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsUserDefineOutcomeEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsUserInterruptEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsUserMCPSkillConfirmationEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsUserMessageEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsUserToolConfirmationEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsWorkflowRunCreatedEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsWorkflowRunErrorEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsWorkflowRunPhaseEndedEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsWorkflowRunPhaseStartedEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsWorkflowRunStatusEndedEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsWorkflowRunStatusIdleEvent;
use Anthropic\Beta\Sessions\Events\ManagedAgentsWorkflowRunStatusRunningEvent;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * Server-sent event in a single thread's stream.
 *
 * @phpstan-import-type ManagedAgentsUserMessageEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsUserMessageEvent
 * @phpstan-import-type ManagedAgentsUserInterruptEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsUserInterruptEvent
 * @phpstan-import-type ManagedAgentsUserToolConfirmationEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsUserToolConfirmationEvent
 * @phpstan-import-type ManagedAgentsUserCustomToolResultEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsUserCustomToolResultEvent
 * @phpstan-import-type ManagedAgentsAgentCustomToolUseEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentCustomToolUseEvent
 * @phpstan-import-type ManagedAgentsAgentMessageEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentMessageEvent
 * @phpstan-import-type ManagedAgentsAgentThinkingEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentThinkingEvent
 * @phpstan-import-type ManagedAgentsAgentMCPToolUseEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentMCPToolUseEvent
 * @phpstan-import-type ManagedAgentsAgentMCPToolResultEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentMCPToolResultEvent
 * @phpstan-import-type ManagedAgentsAgentToolUseEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentToolUseEvent
 * @phpstan-import-type ManagedAgentsAgentToolResultEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentToolResultEvent
 * @phpstan-import-type ManagedAgentsAgentThreadMessageReceivedEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentThreadMessageReceivedEvent
 * @phpstan-import-type ManagedAgentsAgentThreadMessageSentEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentThreadMessageSentEvent
 * @phpstan-import-type ManagedAgentsAgentThreadContextCompactedEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentThreadContextCompactedEvent
 * @phpstan-import-type ManagedAgentsSessionErrorEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSessionErrorEvent
 * @phpstan-import-type ManagedAgentsSessionStatusRescheduledEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSessionStatusRescheduledEvent
 * @phpstan-import-type ManagedAgentsSessionStatusRunningEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSessionStatusRunningEvent
 * @phpstan-import-type ManagedAgentsSessionStatusIdleEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSessionStatusIdleEvent
 * @phpstan-import-type ManagedAgentsSessionStatusTerminatedEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSessionStatusTerminatedEvent
 * @phpstan-import-type ManagedAgentsSessionThreadCreatedEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSessionThreadCreatedEvent
 * @phpstan-import-type ManagedAgentsSpanOutcomeEvaluationStartEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSpanOutcomeEvaluationStartEvent
 * @phpstan-import-type ManagedAgentsSpanOutcomeEvaluationEndEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSpanOutcomeEvaluationEndEvent
 * @phpstan-import-type ManagedAgentsSpanModelRequestStartEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSpanModelRequestStartEvent
 * @phpstan-import-type ManagedAgentsSpanModelRequestEndEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSpanModelRequestEndEvent
 * @phpstan-import-type ManagedAgentsSpanOutcomeEvaluationOngoingEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSpanOutcomeEvaluationOngoingEvent
 * @phpstan-import-type ManagedAgentsUserDefineOutcomeEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsUserDefineOutcomeEvent
 * @phpstan-import-type ManagedAgentsSessionDeletedEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSessionDeletedEvent
 * @phpstan-import-type ManagedAgentsSessionThreadStatusRunningEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSessionThreadStatusRunningEvent
 * @phpstan-import-type ManagedAgentsSessionThreadStatusIdleEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSessionThreadStatusIdleEvent
 * @phpstan-import-type ManagedAgentsSessionThreadStatusTerminatedEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSessionThreadStatusTerminatedEvent
 * @phpstan-import-type BetaManagedAgentsUserToolResultEventShape from \Anthropic\Beta\Sessions\BetaManagedAgentsUserToolResultEvent
 * @phpstan-import-type ManagedAgentsSessionThreadStatusRescheduledEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSessionThreadStatusRescheduledEvent
 * @phpstan-import-type BetaManagedAgentsSessionUpdatedEventShape from \Anthropic\Beta\Sessions\BetaManagedAgentsSessionUpdatedEvent
 * @phpstan-import-type BetaManagedAgentsStartEventShape from \Anthropic\Beta\Sessions\BetaManagedAgentsStartEvent
 * @phpstan-import-type BetaManagedAgentsDeltaEventShape from \Anthropic\Beta\Sessions\BetaManagedAgentsDeltaEvent
 * @phpstan-import-type BetaManagedAgentsSystemMessageEventShape from \Anthropic\Beta\Sessions\BetaManagedAgentsSystemMessageEvent
 * @phpstan-import-type BetaManagedAgentsSessionUsageEventShape from \Anthropic\Beta\Sessions\BetaManagedAgentsSessionUsageEvent
 * @phpstan-import-type ManagedAgentsAgentMCPSkillReadEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentMCPSkillReadEvent
 * @phpstan-import-type ManagedAgentsAgentMCPSkillReadResultEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentMCPSkillReadResultEvent
 * @phpstan-import-type ManagedAgentsUserMCPSkillConfirmationEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsUserMCPSkillConfirmationEvent
 * @phpstan-import-type ManagedAgentsWorkflowRunCreatedEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsWorkflowRunCreatedEvent
 * @phpstan-import-type ManagedAgentsWorkflowRunStatusEndedEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsWorkflowRunStatusEndedEvent
 * @phpstan-import-type ManagedAgentsWorkflowRunPhaseStartedEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsWorkflowRunPhaseStartedEvent
 * @phpstan-import-type ManagedAgentsWorkflowRunPhaseEndedEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsWorkflowRunPhaseEndedEvent
 * @phpstan-import-type ManagedAgentsWorkflowRunStatusRunningEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsWorkflowRunStatusRunningEvent
 * @phpstan-import-type ManagedAgentsWorkflowRunStatusIdleEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsWorkflowRunStatusIdleEvent
 * @phpstan-import-type ManagedAgentsWorkflowRunErrorEventShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsWorkflowRunErrorEvent
 *
 * @phpstan-type ManagedAgentsStreamSessionThreadEventsVariants = ManagedAgentsUserMessageEvent|ManagedAgentsUserInterruptEvent|ManagedAgentsUserToolConfirmationEvent|ManagedAgentsUserCustomToolResultEvent|ManagedAgentsAgentCustomToolUseEvent|ManagedAgentsAgentMessageEvent|ManagedAgentsAgentThinkingEvent|ManagedAgentsAgentMCPToolUseEvent|ManagedAgentsAgentMCPToolResultEvent|ManagedAgentsAgentToolUseEvent|ManagedAgentsAgentToolResultEvent|ManagedAgentsAgentThreadMessageReceivedEvent|ManagedAgentsAgentThreadMessageSentEvent|ManagedAgentsAgentThreadContextCompactedEvent|ManagedAgentsSessionErrorEvent|ManagedAgentsSessionStatusRescheduledEvent|ManagedAgentsSessionStatusRunningEvent|ManagedAgentsSessionStatusIdleEvent|ManagedAgentsSessionStatusTerminatedEvent|ManagedAgentsSessionThreadCreatedEvent|ManagedAgentsSpanOutcomeEvaluationStartEvent|ManagedAgentsSpanOutcomeEvaluationEndEvent|ManagedAgentsSpanModelRequestStartEvent|ManagedAgentsSpanModelRequestEndEvent|ManagedAgentsSpanOutcomeEvaluationOngoingEvent|ManagedAgentsUserDefineOutcomeEvent|ManagedAgentsSessionDeletedEvent|ManagedAgentsSessionThreadStatusRunningEvent|ManagedAgentsSessionThreadStatusIdleEvent|ManagedAgentsSessionThreadStatusTerminatedEvent|BetaManagedAgentsUserToolResultEvent|ManagedAgentsSessionThreadStatusRescheduledEvent|BetaManagedAgentsSessionUpdatedEvent|BetaManagedAgentsStartEvent|BetaManagedAgentsDeltaEvent|BetaManagedAgentsSystemMessageEvent|BetaManagedAgentsSessionUsageEvent|ManagedAgentsAgentMCPSkillReadEvent|ManagedAgentsAgentMCPSkillReadResultEvent|ManagedAgentsUserMCPSkillConfirmationEvent|ManagedAgentsWorkflowRunCreatedEvent|ManagedAgentsWorkflowRunStatusEndedEvent|ManagedAgentsWorkflowRunPhaseStartedEvent|ManagedAgentsWorkflowRunPhaseEndedEvent|ManagedAgentsWorkflowRunStatusRunningEvent|ManagedAgentsWorkflowRunStatusIdleEvent|ManagedAgentsWorkflowRunErrorEvent
 * @phpstan-type ManagedAgentsStreamSessionThreadEventsShape = ManagedAgentsStreamSessionThreadEventsVariants|ManagedAgentsUserMessageEventShape|ManagedAgentsUserInterruptEventShape|ManagedAgentsUserToolConfirmationEventShape|ManagedAgentsUserCustomToolResultEventShape|ManagedAgentsAgentCustomToolUseEventShape|ManagedAgentsAgentMessageEventShape|ManagedAgentsAgentThinkingEventShape|ManagedAgentsAgentMCPToolUseEventShape|ManagedAgentsAgentMCPToolResultEventShape|ManagedAgentsAgentToolUseEventShape|ManagedAgentsAgentToolResultEventShape|ManagedAgentsAgentThreadMessageReceivedEventShape|ManagedAgentsAgentThreadMessageSentEventShape|ManagedAgentsAgentThreadContextCompactedEventShape|ManagedAgentsSessionErrorEventShape|ManagedAgentsSessionStatusRescheduledEventShape|ManagedAgentsSessionStatusRunningEventShape|ManagedAgentsSessionStatusIdleEventShape|ManagedAgentsSessionStatusTerminatedEventShape|ManagedAgentsSessionThreadCreatedEventShape|ManagedAgentsSpanOutcomeEvaluationStartEventShape|ManagedAgentsSpanOutcomeEvaluationEndEventShape|ManagedAgentsSpanModelRequestStartEventShape|ManagedAgentsSpanModelRequestEndEventShape|ManagedAgentsSpanOutcomeEvaluationOngoingEventShape|ManagedAgentsUserDefineOutcomeEventShape|ManagedAgentsSessionDeletedEventShape|ManagedAgentsSessionThreadStatusRunningEventShape|ManagedAgentsSessionThreadStatusIdleEventShape|ManagedAgentsSessionThreadStatusTerminatedEventShape|BetaManagedAgentsUserToolResultEventShape|ManagedAgentsSessionThreadStatusRescheduledEventShape|BetaManagedAgentsSessionUpdatedEventShape|BetaManagedAgentsStartEventShape|BetaManagedAgentsDeltaEventShape|BetaManagedAgentsSystemMessageEventShape|BetaManagedAgentsSessionUsageEventShape|ManagedAgentsAgentMCPSkillReadEventShape|ManagedAgentsAgentMCPSkillReadResultEventShape|ManagedAgentsUserMCPSkillConfirmationEventShape|ManagedAgentsWorkflowRunCreatedEventShape|ManagedAgentsWorkflowRunStatusEndedEventShape|ManagedAgentsWorkflowRunPhaseStartedEventShape|ManagedAgentsWorkflowRunPhaseEndedEventShape|ManagedAgentsWorkflowRunStatusRunningEventShape|ManagedAgentsWorkflowRunStatusIdleEventShape|ManagedAgentsWorkflowRunErrorEventShape
 */
final class ManagedAgentsStreamSessionThreadEvents implements ConverterSource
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
            'user.message' => ManagedAgentsUserMessageEvent::class,
            'user.interrupt' => ManagedAgentsUserInterruptEvent::class,
            'user.tool_confirmation' => ManagedAgentsUserToolConfirmationEvent::class,
            'user.custom_tool_result' => ManagedAgentsUserCustomToolResultEvent::class,
            'agent.custom_tool_use' => ManagedAgentsAgentCustomToolUseEvent::class,
            'agent.message' => ManagedAgentsAgentMessageEvent::class,
            'agent.thinking' => ManagedAgentsAgentThinkingEvent::class,
            'agent.mcp_tool_use' => ManagedAgentsAgentMCPToolUseEvent::class,
            'agent.mcp_tool_result' => ManagedAgentsAgentMCPToolResultEvent::class,
            'agent.tool_use' => ManagedAgentsAgentToolUseEvent::class,
            'agent.tool_result' => ManagedAgentsAgentToolResultEvent::class,
            'agent.thread_message_received' => ManagedAgentsAgentThreadMessageReceivedEvent::class,
            'agent.thread_message_sent' => ManagedAgentsAgentThreadMessageSentEvent::class,
            'agent.thread_context_compacted' => ManagedAgentsAgentThreadContextCompactedEvent::class,
            'session.error' => ManagedAgentsSessionErrorEvent::class,
            'session.status_rescheduled' => ManagedAgentsSessionStatusRescheduledEvent::class,
            'session.status_running' => ManagedAgentsSessionStatusRunningEvent::class,
            'session.status_idle' => ManagedAgentsSessionStatusIdleEvent::class,
            'session.status_terminated' => ManagedAgentsSessionStatusTerminatedEvent::class,
            'session.thread_created' => ManagedAgentsSessionThreadCreatedEvent::class,
            'span.outcome_evaluation_start' => ManagedAgentsSpanOutcomeEvaluationStartEvent::class,
            'span.outcome_evaluation_end' => ManagedAgentsSpanOutcomeEvaluationEndEvent::class,
            'span.model_request_start' => ManagedAgentsSpanModelRequestStartEvent::class,
            'span.model_request_end' => ManagedAgentsSpanModelRequestEndEvent::class,
            'span.outcome_evaluation_ongoing' => ManagedAgentsSpanOutcomeEvaluationOngoingEvent::class,
            'user.define_outcome' => ManagedAgentsUserDefineOutcomeEvent::class,
            'session.deleted' => ManagedAgentsSessionDeletedEvent::class,
            'session.thread_status_running' => ManagedAgentsSessionThreadStatusRunningEvent::class,
            'session.thread_status_idle' => ManagedAgentsSessionThreadStatusIdleEvent::class,
            'session.thread_status_terminated' => ManagedAgentsSessionThreadStatusTerminatedEvent::class,
            'user.tool_result' => BetaManagedAgentsUserToolResultEvent::class,
            'session.thread_status_rescheduled' => ManagedAgentsSessionThreadStatusRescheduledEvent::class,
            'session.updated' => BetaManagedAgentsSessionUpdatedEvent::class,
            'event_start' => BetaManagedAgentsStartEvent::class,
            'event_delta' => BetaManagedAgentsDeltaEvent::class,
            'system.message' => BetaManagedAgentsSystemMessageEvent::class,
            'session.usage' => BetaManagedAgentsSessionUsageEvent::class,
            'agent.mcp_skill_read' => ManagedAgentsAgentMCPSkillReadEvent::class,
            'agent.mcp_skill_read_result' => ManagedAgentsAgentMCPSkillReadResultEvent::class,
            'user.mcp_skill_confirmation' => ManagedAgentsUserMCPSkillConfirmationEvent::class,
            'workflow_run.created' => ManagedAgentsWorkflowRunCreatedEvent::class,
            'workflow_run.status_ended' => ManagedAgentsWorkflowRunStatusEndedEvent::class,
            'workflow_run.phase_started' => ManagedAgentsWorkflowRunPhaseStartedEvent::class,
            'workflow_run.phase_ended' => ManagedAgentsWorkflowRunPhaseEndedEvent::class,
            'workflow_run.status_running' => ManagedAgentsWorkflowRunStatusRunningEvent::class,
            'workflow_run.status_idle' => ManagedAgentsWorkflowRunStatusIdleEvent::class,
            'workflow_run.error' => ManagedAgentsWorkflowRunErrorEvent::class,
        ];
    }
}
