<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Bedrock\Sessions;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\Sessions\Events\BedrockEventListParams;
use Anthropic\Beta\Bedrock\Sessions\Events\BedrockEventListParams\Order;
use Anthropic\Beta\Bedrock\Sessions\Events\BedrockEventSendParams;
use Anthropic\Beta\Bedrock\Sessions\Events\BedrockEventStreamParams;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockAgentMCPElicitationEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockAgentMCPToolResultEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockAgentToolResultEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockSessionErrorEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockSessionEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockSessionEventType;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserCustomToolResultEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserDefineOutcomeEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserInterruptEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserMCPElicitationResponseEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserMessageEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserToolConfirmationEvent;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsSendBedrockSessionEvents;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsStreamBedrockSessionEvents;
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
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Contracts\BaseStream;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\APICall;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Bedrock\Sessions\BedrockEventsRawContract;
use Anthropic\SSEStream;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 * @phpstan-import-type BetaManagedAgentsBedrockEventParamsShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockEventParams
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
     * Lists the session's events. The result of a built-in tool call can be a `user.tool_result` event or an `agent.tool_result` event, so handle both.
     *
     * @param string $sessionID Path param: Session ID to list events for.
     * @param array{
     *   createdAtGt?: \DateTimeInterface,
     *   createdAtGte?: \DateTimeInterface,
     *   createdAtLt?: \DateTimeInterface,
     *   createdAtLte?: \DateTimeInterface,
     *   limit?: int,
     *   order?: Order|value-of<Order>,
     *   page?: string,
     *   types?: list<BetaManagedAgentsBedrockSessionEventType|value-of<BetaManagedAgentsBedrockSessionEventType>>,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|BedrockEventListParams $params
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
    ): BaseResponse {
        [$parsed, $options] = BedrockEventListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(
            [
                'createdAtGt',
                'createdAtGte',
                'createdAtLt',
                'createdAtLte',
                'limit',
                'order',
                'page',
                'types',
            ],
        );

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/sessions/%1$s/events', $sessionID],
            query: Util::array_transform_keys(
                array_intersect_key($parsed, $query_params),
                [
                    'createdAtGt' => 'created_at[gt]',
                    'createdAtGte' => 'created_at[gte]',
                    'createdAtLt' => 'created_at[lt]',
                    'createdAtLte' => 'created_at[lte]',
                ],
            ),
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
                    name: 'anthropic.sessions.events.list',
                    route: '/v1/sessions/{session_id}/events',
                    query: [
                        'created_at[gt]',
                        'created_at[gte]',
                        'created_at[lt]',
                        'created_at[lte]',
                        'limit',
                        'order',
                        'page',
                        'types',
                    ],
                    attributes: ['anthropic.session.id' => $sessionID],
                ),
            ),
            convert: BetaManagedAgentsBedrockSessionEvent::class,
            page: PageCursor::class,
        );
    }

    /**
     * @api
     *
     * Sends events to the session. Unless it holds only `user.interrupt` events, the request tries to start the session's sandbox if none is running. In a session that has an `s3_mount` or `s3_object` resource, the request does not wait for the sandbox: if the sandbox does not start, the request still succeeds. In such a session, `session.error` events report a failed mount or copy, or a `working_directory` that cannot be created, and can report other causes. Messages the session accepted are kept if the sandbox does not start, so do not send them again. In a session with no S3 resource and no S3 skills folder, the request can wait for the sandbox and fail if it does not start.
     *
     * @param string $sessionID Path param: Session ID to send events to.
     * @param array{
     *   events: list<BetaManagedAgentsBedrockEventParamsShape>,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|BedrockEventSendParams $params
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
    ): BaseResponse {
        [$parsed, $options] = BedrockEventSendParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['betas' => 'anthropic-beta'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/sessions/%1$s/events', $sessionID],
            headers: Util::array_transform_keys(
                array_intersect_key(
                    $parsed,
                    array_flip(array_keys($header_params)),
                ),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params)),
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
                    name: 'anthropic.sessions.events.send',
                    route: '/v1/sessions/{session_id}/events',
                    attributes: ['anthropic.session.id' => $sessionID],
                ),
            ),
            convert: BetaManagedAgentsSendBedrockSessionEvents::class,
        );
    }

    /**
     * @api
     *
     * @param string $sessionID Path param: Session ID to stream events from.
     * @param array{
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
        string $sessionID,
        array|BedrockEventStreamParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockEventStreamParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(['eventDeltas']);

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/sessions/%1$s/events/stream', $sessionID],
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
                    name: 'anthropic.sessions.events.stream',
                    route: '/v1/sessions/{session_id}/events/stream',
                    query: ['event_deltas'],
                    attributes: ['anthropic.session.id' => $sessionID],
                ),
            ),
            convert: BetaManagedAgentsStreamBedrockSessionEvents::class,
            stream: SSEStream::class,
        );
    }
}
