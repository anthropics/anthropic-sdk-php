<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Beta\Bedrock\Sessions;

use Anthropic\Beta\Bedrock\Sessions\Events\BedrockEventListParams;
use Anthropic\Beta\Bedrock\Sessions\Events\BedrockEventSendParams;
use Anthropic\Beta\Bedrock\Sessions\Events\BedrockEventStreamParams;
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
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsSendBedrockSessionEvents;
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
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Contracts\BaseStream;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface BedrockEventsRawContract
{
    /**
     * @api
     *
     * @param string $sessionID Path param: Session ID to list events for.
     * @param array<string,mixed>|BedrockEventListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<BetaManagedAgentsBedrockUserMessageEvent|BetaManagedAgentsBedrockUserInterruptEvent|BetaManagedAgentsBedrockUserToolConfirmationEvent|BetaManagedAgentsBedrockUserCustomToolResultEvent|BetaManagedAgentsBedrockUserDefineOutcomeEvent|BetaManagedAgentsUserToolResultEvent|ManagedAgentsBedrockSystemMessageEvent|ManagedAgentsAgentCustomToolUseEvent|ManagedAgentsAgentMessageEvent|ManagedAgentsAgentThinkingEvent|ManagedAgentsAgentMCPToolUseEvent|BetaManagedAgentsBedrockAgentMCPToolResultEvent|ManagedAgentsAgentToolUseEvent|BetaManagedAgentsBedrockAgentToolResultEvent|ManagedAgentsAgentThreadMessageReceivedEvent|ManagedAgentsAgentThreadMessageSentEvent|ManagedAgentsAgentThreadContextCompactedEvent|BetaManagedAgentsBedrockSessionErrorEvent|ManagedAgentsSessionStatusRescheduledEvent|ManagedAgentsSessionStatusRunningEvent|ManagedAgentsSessionStatusIdleEvent|ManagedAgentsSessionStatusTerminatedEvent|ManagedAgentsSessionThreadCreatedEvent|ManagedAgentsSessionThreadStatusRunningEvent|ManagedAgentsSessionThreadStatusIdleEvent|ManagedAgentsSessionThreadStatusTerminatedEvent|ManagedAgentsSessionThreadStatusRescheduledEvent|ManagedAgentsBedrockSessionUpdatedEvent|ManagedAgentsSessionDeletedEvent|BetaManagedAgentsSessionUsageEvent|BetaManagedAgentsBedrockAgentMCPElicitationEvent|BetaManagedAgentsBedrockUserMCPElicitationResponseEvent|ManagedAgentsSpanModelRequestStartEvent|ManagedAgentsSpanModelRequestEndEvent|ManagedAgentsSpanOutcomeEvaluationStartEvent|ManagedAgentsSpanOutcomeEvaluationOngoingEvent|ManagedAgentsSpanOutcomeEvaluationEndEvent>>
     *
     * @throws APIException
     */
    public function list(
        string $sessionID,
        array|BedrockEventListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $sessionID Path param: Session ID to send events to.
     * @param array<string,mixed>|BedrockEventSendParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaManagedAgentsSendBedrockSessionEvents>
     *
     * @throws APIException
     */
    public function send(
        string $sessionID,
        array|BedrockEventSendParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $sessionID Path param: Session ID to stream events from.
     * @param array<string,mixed>|BedrockEventStreamParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BaseStream<BetaManagedAgentsBedrockUserMessageEvent|BetaManagedAgentsBedrockUserInterruptEvent|BetaManagedAgentsBedrockUserToolConfirmationEvent|BetaManagedAgentsBedrockUserCustomToolResultEvent|BetaManagedAgentsBedrockUserDefineOutcomeEvent|BetaManagedAgentsUserToolResultEvent|ManagedAgentsBedrockSystemMessageEvent|ManagedAgentsAgentCustomToolUseEvent|ManagedAgentsAgentMessageEvent|ManagedAgentsAgentThinkingEvent|ManagedAgentsAgentMCPToolUseEvent|BetaManagedAgentsBedrockAgentMCPToolResultEvent|ManagedAgentsAgentToolUseEvent|BetaManagedAgentsBedrockAgentToolResultEvent|ManagedAgentsAgentThreadMessageReceivedEvent|ManagedAgentsAgentThreadMessageSentEvent|ManagedAgentsAgentThreadContextCompactedEvent|BetaManagedAgentsBedrockSessionErrorEvent|ManagedAgentsSessionStatusRescheduledEvent|ManagedAgentsSessionStatusRunningEvent|ManagedAgentsSessionStatusIdleEvent|ManagedAgentsSessionStatusTerminatedEvent|ManagedAgentsSessionThreadCreatedEvent|ManagedAgentsSessionThreadStatusRunningEvent|ManagedAgentsSessionThreadStatusIdleEvent|ManagedAgentsSessionThreadStatusTerminatedEvent|ManagedAgentsSessionThreadStatusRescheduledEvent|ManagedAgentsBedrockSessionUpdatedEvent|ManagedAgentsSessionDeletedEvent|BetaManagedAgentsSessionUsageEvent|BetaManagedAgentsBedrockAgentMCPElicitationEvent|BetaManagedAgentsBedrockUserMCPElicitationResponseEvent|ManagedAgentsSpanModelRequestStartEvent|ManagedAgentsSpanModelRequestEndEvent|ManagedAgentsSpanOutcomeEvaluationStartEvent|ManagedAgentsSpanOutcomeEvaluationOngoingEvent|ManagedAgentsSpanOutcomeEvaluationEndEvent|BetaManagedAgentsStartEvent|BetaManagedAgentsDeltaEvent>>
     *
     * @throws APIException
     */
    public function streamStream(
        string $sessionID,
        array|BedrockEventStreamParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
