<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Bedrock\Sessions\Threads;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockAgentMCPElicitationEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockAgentMCPToolResultEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockAgentToolResultEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockSessionErrorEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockSessionEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserCustomToolResultEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserDefineOutcomeEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserInterruptEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserMCPElicitationResponseEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserMessageEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserToolConfirmationEvent;
use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockDeltaType;
use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionUpdatedEvent;
use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSystemMessageEvent;
use Anthropic\Beta\Bedrock\Sessions\Threads\BetaManagedAgentsStreamBedrockSessionThreadEvents;
use Anthropic\Beta\Bedrock\Sessions\Threads\Events\BedrockEventListParams;
use Anthropic\Beta\Bedrock\Sessions\Threads\Events\BedrockEventStreamParams;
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
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Contracts\BaseStream;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\APICall;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Bedrock\Sessions\Threads\BedrockEventsRawContract;
use Anthropic\SSEStream;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class BedrockEventsRawService implements BedrockEventsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Lists the thread's events. The result of a built-in tool call can be a `user.tool_result` event or an `agent.tool_result` event, so handle both.
     *
     * @param string $threadID Path param: Thread ID to list events for.
     * @param array{
     *   sessionID: string,
     *   limit?: int,
     *   page?: string,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|BedrockEventListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<BetaManagedAgentsBedrockUserMessageEvent|BetaManagedAgentsBedrockUserInterruptEvent|BetaManagedAgentsBedrockUserToolConfirmationEvent|BetaManagedAgentsBedrockUserCustomToolResultEvent|BetaManagedAgentsBedrockUserDefineOutcomeEvent|BetaManagedAgentsUserToolResultEvent|ManagedAgentsBedrockSystemMessageEvent|ManagedAgentsAgentCustomToolUseEvent|ManagedAgentsAgentMessageEvent|ManagedAgentsAgentThinkingEvent|ManagedAgentsAgentMCPToolUseEvent|BetaManagedAgentsBedrockAgentMCPToolResultEvent|ManagedAgentsAgentToolUseEvent|BetaManagedAgentsBedrockAgentToolResultEvent|ManagedAgentsAgentThreadMessageReceivedEvent|ManagedAgentsAgentThreadMessageSentEvent|ManagedAgentsAgentThreadContextCompactedEvent|BetaManagedAgentsBedrockSessionErrorEvent|ManagedAgentsSessionStatusRescheduledEvent|ManagedAgentsSessionStatusRunningEvent|ManagedAgentsSessionStatusIdleEvent|ManagedAgentsSessionStatusTerminatedEvent|ManagedAgentsSessionThreadCreatedEvent|ManagedAgentsSessionThreadStatusRunningEvent|ManagedAgentsSessionThreadStatusIdleEvent|ManagedAgentsSessionThreadStatusTerminatedEvent|ManagedAgentsSessionThreadStatusRescheduledEvent|ManagedAgentsBedrockSessionUpdatedEvent|ManagedAgentsSessionDeletedEvent|BetaManagedAgentsSessionUsageEvent|BetaManagedAgentsBedrockAgentMCPElicitationEvent|BetaManagedAgentsBedrockUserMCPElicitationResponseEvent|ManagedAgentsSpanModelRequestStartEvent|ManagedAgentsSpanModelRequestEndEvent|ManagedAgentsSpanOutcomeEvaluationStartEvent|ManagedAgentsSpanOutcomeEvaluationOngoingEvent|ManagedAgentsSpanOutcomeEvaluationEndEvent>>
     *
     * @throws APIException
     */
    public function list(
        string $threadID,
        array|BedrockEventListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockEventListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $sessionID = $parsed['sessionID'];
        unset($parsed['sessionID']);
        $query_params = array_flip(['limit', 'page']);

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'v1/sessions/%1$s/threads/%2$s/events', $sessionID, $threadID,
            ],
            query: array_intersect_key($parsed, $query_params),
            headers: Util::array_transform_keys(
                $header_params,
                ['betas' => 'anthropic-beta'],
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'managed-agents-2026-04-01',
                    ],
                ],
                $options,
            )->withQualifiers(
                ['beta' => 'true', 'bedrock' => 'true']
            )->withAPICall(
                new APICall(
                    name: 'anthropic.sessions.threads.events.list',
                    route: '/v1/sessions/{session_id}/threads/{thread_id}/events',
                    query: ['limit', 'page'],
                    attributes: [
                        'anthropic.session.id' => $sessionID,
                        'anthropic.session.thread.id' => $threadID,
                    ],
                ),
            ),
            convert: BetaManagedAgentsBedrockSessionEvent::class,
            page: PageCursor::class,
        );
    }

    /**
     * @api
     *
     * @param string $threadID Path param: Thread ID to stream events from.
     * @param array{
     *   sessionID: string,
     *   eventDeltas?: list<ManagedAgentsBedrockDeltaType|value-of<ManagedAgentsBedrockDeltaType>>,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|BedrockEventStreamParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BaseStream<BetaManagedAgentsBedrockUserMessageEvent|BetaManagedAgentsBedrockUserInterruptEvent|BetaManagedAgentsBedrockUserToolConfirmationEvent|BetaManagedAgentsBedrockUserCustomToolResultEvent|BetaManagedAgentsBedrockUserDefineOutcomeEvent|BetaManagedAgentsUserToolResultEvent|ManagedAgentsBedrockSystemMessageEvent|ManagedAgentsAgentCustomToolUseEvent|ManagedAgentsAgentMessageEvent|ManagedAgentsAgentThinkingEvent|ManagedAgentsAgentMCPToolUseEvent|BetaManagedAgentsBedrockAgentMCPToolResultEvent|ManagedAgentsAgentToolUseEvent|BetaManagedAgentsBedrockAgentToolResultEvent|ManagedAgentsAgentThreadMessageReceivedEvent|ManagedAgentsAgentThreadMessageSentEvent|ManagedAgentsAgentThreadContextCompactedEvent|BetaManagedAgentsBedrockSessionErrorEvent|ManagedAgentsSessionStatusRescheduledEvent|ManagedAgentsSessionStatusRunningEvent|ManagedAgentsSessionStatusIdleEvent|ManagedAgentsSessionStatusTerminatedEvent|ManagedAgentsSessionThreadCreatedEvent|ManagedAgentsSessionThreadStatusRunningEvent|ManagedAgentsSessionThreadStatusIdleEvent|ManagedAgentsSessionThreadStatusTerminatedEvent|ManagedAgentsSessionThreadStatusRescheduledEvent|ManagedAgentsBedrockSessionUpdatedEvent|ManagedAgentsSessionDeletedEvent|BetaManagedAgentsSessionUsageEvent|BetaManagedAgentsBedrockAgentMCPElicitationEvent|BetaManagedAgentsBedrockUserMCPElicitationResponseEvent|ManagedAgentsSpanModelRequestStartEvent|ManagedAgentsSpanModelRequestEndEvent|ManagedAgentsSpanOutcomeEvaluationStartEvent|ManagedAgentsSpanOutcomeEvaluationOngoingEvent|ManagedAgentsSpanOutcomeEvaluationEndEvent|BetaManagedAgentsStartEvent|BetaManagedAgentsDeltaEvent>>
     *
     * @throws APIException
     */
    public function streamStream(
        string $threadID,
        array|BedrockEventStreamParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockEventStreamParams::parseRequest(
            $params,
            $requestOptions,
        );
        $sessionID = $parsed['sessionID'];
        unset($parsed['sessionID']);
        $query_params = array_flip(['eventDeltas']);

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'v1/sessions/%1$s/threads/%2$s/stream', $sessionID, $threadID,
            ],
            query: Util::array_transform_keys(
                array_intersect_key($parsed, $query_params),
                ['eventDeltas' => 'event_deltas'],
            ),
            headers: Util::array_transform_keys(
                ['Accept' => 'text/event-stream', ...$header_params],
                ['betas' => 'anthropic-beta'],
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'managed-agents-2026-04-01',
                    ],
                ],
                $options,
            )->withQualifiers(
                ['beta' => 'true', 'bedrock' => 'true']
            )->withAPICall(
                new APICall(
                    name: 'anthropic.sessions.threads.events.stream',
                    route: '/v1/sessions/{session_id}/threads/{thread_id}/stream',
                    query: ['event_deltas'],
                    attributes: [
                        'anthropic.session.id' => $sessionID,
                        'anthropic.session.thread.id' => $threadID,
                    ],
                ),
            ),
            convert: BetaManagedAgentsStreamBedrockSessionThreadEvents::class,
            stream: SSEStream::class,
        );
    }
}
