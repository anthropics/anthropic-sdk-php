<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Bedrock\Sessions;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\Sessions\Threads\BedrockThreadArchiveParams;
use Anthropic\Beta\Bedrock\Sessions\Threads\BedrockThreadListParams;
use Anthropic\Beta\Bedrock\Sessions\Threads\BedrockThreadRetrieveParams;
use Anthropic\Beta\Bedrock\Sessions\Threads\BetaManagedAgentsBedrockSessionThread;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\ApiCallInfo;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Bedrock\Sessions\BedrockThreadsRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class BedrockThreadsRawService implements BedrockThreadsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Get Session Thread
     *
     * @param string $threadID Path param: Unique identifier of the thread to retrieve.
     * @param array{
     *   sessionID: string, betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>
     * }|BedrockThreadRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaManagedAgentsBedrockSessionThread>
     *
     * @throws APIException
     */
    public function retrieve(
        string $threadID,
        array|BedrockThreadRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockThreadRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );
        $sessionID = $parsed['sessionID'];
        unset($parsed['sessionID']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/sessions/%1$s/threads/%2$s', $sessionID, $threadID],
            headers: Util::array_transform_keys(
                $parsed,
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
            )->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.sessions.threads.retrieve',
                    route: '/v1/sessions/{session_id}/threads/{thread_id}',
                    attributes: [
                        'anthropic.session.id' => $sessionID,
                        'anthropic.session.thread.id' => $threadID,
                    ],
                ),
            ),
            convert: BetaManagedAgentsBedrockSessionThread::class,
        );
    }

    /**
     * @api
     *
     * List Session Threads
     *
     * @param string $sessionID Path param: Session ID to list threads for.
     * @param array{
     *   limit?: int,
     *   page?: string,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|BedrockThreadListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<BetaManagedAgentsBedrockSessionThread>>
     *
     * @throws APIException
     */
    public function list(
        string $sessionID,
        array|BedrockThreadListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockThreadListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(['limit', 'page']);

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/sessions/%1$s/threads', $sessionID],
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
            )->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.sessions.threads.list',
                    route: '/v1/sessions/{session_id}/threads',
                    query: ['limit', 'page'],
                    attributes: ['anthropic.session.id' => $sessionID],
                ),
            ),
            convert: BetaManagedAgentsBedrockSessionThread::class,
            page: PageCursor::class,
        );
    }

    /**
     * @api
     *
     * Archive Session Thread
     *
     * @param string $threadID Path param: Unique identifier of the thread to archive.
     * @param array{
     *   sessionID: string, betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>
     * }|BedrockThreadArchiveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaManagedAgentsBedrockSessionThread>
     *
     * @throws APIException
     */
    public function archive(
        string $threadID,
        array|BedrockThreadArchiveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockThreadArchiveParams::parseRequest(
            $params,
            $requestOptions,
        );
        $sessionID = $parsed['sessionID'];
        unset($parsed['sessionID']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'v1/sessions/%1$s/threads/%2$s/archive', $sessionID, $threadID,
            ],
            headers: Util::array_transform_keys(
                $parsed,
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
            )->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.sessions.threads.archive',
                    route: '/v1/sessions/{session_id}/threads/{thread_id}/archive',
                    attributes: [
                        'anthropic.session.id' => $sessionID,
                        'anthropic.session.thread.id' => $threadID,
                    ],
                ),
            ),
            convert: BetaManagedAgentsBedrockSessionThread::class,
        );
    }
}
