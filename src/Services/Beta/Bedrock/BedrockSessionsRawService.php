<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Bedrock;

use Anthropic\Beta\Agents\BetaManagedAgentsAWSRoleExecutionIdentityParams;
use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\Sessions\BedrockSessionArchiveParams;
use Anthropic\Beta\Bedrock\Sessions\BedrockSessionCreateParams;
use Anthropic\Beta\Bedrock\Sessions\BedrockSessionDeleteParams;
use Anthropic\Beta\Bedrock\Sessions\BedrockSessionListParams;
use Anthropic\Beta\Bedrock\Sessions\BedrockSessionListParams\Order;
use Anthropic\Beta\Bedrock\Sessions\BedrockSessionListParams\Status;
use Anthropic\Beta\Bedrock\Sessions\BedrockSessionRetrieveParams;
use Anthropic\Beta\Bedrock\Sessions\BedrockSessionUpdateParams;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserMessageEventParams;
use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSession;
use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionAgentUpdate;
use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionListItem;
use Anthropic\Beta\Sessions\BetaManagedAgentsBudgetLimit;
use Anthropic\Beta\Sessions\BetaManagedAgentsDeletedSession;
use Anthropic\BidirectionalPageCursor;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\ApiCallInfo;
use Anthropic\Core\Util;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Bedrock\BedrockSessionsRawContract;

/**
 * @phpstan-import-type AgentShape from \Anthropic\Beta\Bedrock\Sessions\BedrockSessionCreateParams\Agent
 * @phpstan-import-type BetaManagedAgentsBudgetLimitShape from \Anthropic\Beta\Sessions\BetaManagedAgentsBudgetLimit
 * @phpstan-import-type BetaManagedAgentsAWSRoleExecutionIdentityParamsShape from \Anthropic\Beta\Agents\BetaManagedAgentsAWSRoleExecutionIdentityParams
 * @phpstan-import-type BetaManagedAgentsBedrockUserMessageEventParamsShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserMessageEventParams
 * @phpstan-import-type ManagedAgentsBedrockSessionResourceParamsShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionResourceParams
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 * @phpstan-import-type ManagedAgentsBedrockSessionAgentUpdateShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionAgentUpdate
 */
final class BedrockSessionsRawService implements BedrockSessionsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Creates a session. In a session that has an `s3_mount` or `s3_object` resource, `initial_events` start the sandbox, and the request does not wait for it: if the sandbox does not start, the session is still created. In such a session, `session.error` events report a failed mount or copy, or a `working_directory` that cannot be created, and can report other causes. Messages the session accepted in `initial_events` are kept if the sandbox does not start, so do not send them again. In a session with no S3 resource and no S3 skills folder, a request with `initial_events` can wait for the sandbox and fail if it does not start.
     *
     * @param array{
     *   agent: AgentShape,
     *   environmentID: string,
     *   budget?: BetaManagedAgentsBudgetLimit|BetaManagedAgentsBudgetLimitShape,
     *   executionIdentity?: BetaManagedAgentsAWSRoleExecutionIdentityParams|BetaManagedAgentsAWSRoleExecutionIdentityParamsShape,
     *   initialEvents?: list<BetaManagedAgentsBedrockUserMessageEventParams|BetaManagedAgentsBedrockUserMessageEventParamsShape>|null,
     *   metadata?: array<string,string>,
     *   resources?: list<ManagedAgentsBedrockSessionResourceParamsShape>|null,
     *   roleARN?: string,
     *   title?: string|null,
     *   workingDirectory?: string|null,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|BedrockSessionCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsBedrockSession>
     *
     * @throws APIException
     */
    public function create(
        array|BedrockSessionCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockSessionCreateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['betas' => 'anthropic-beta'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'v1/sessions',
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
            )->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.sessions.create',
                    route: '/v1/sessions',
                    createdId: 'anthropic.session.id',
                ),
            ),
            convert: ManagedAgentsBedrockSession::class,
        );
    }

    /**
     * @api
     *
     * Get Session
     *
     * @param string $sessionID Unique identifier of the session to retrieve.
     * @param array{
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>
     * }|BedrockSessionRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsBedrockSession>
     *
     * @throws APIException
     */
    public function retrieve(
        string $sessionID,
        array|BedrockSessionRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockSessionRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/sessions/%1$s', $sessionID],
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
                    name: 'anthropic.sessions.retrieve',
                    route: '/v1/sessions/{session_id}',
                    attributes: ['anthropic.session.id' => $sessionID],
                ),
            ),
            convert: ManagedAgentsBedrockSession::class,
        );
    }

    /**
     * @api
     *
     * Update Session
     *
     * @param string $sessionID Path param: Unique identifier of the session to update.
     * @param array{
     *   agent?: ManagedAgentsBedrockSessionAgentUpdate|ManagedAgentsBedrockSessionAgentUpdateShape|null,
     *   budget?: BetaManagedAgentsBudgetLimit|BetaManagedAgentsBudgetLimitShape|null,
     *   metadata?: array<string,string|null>|null,
     *   title?: string|null,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|BedrockSessionUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsBedrockSession>
     *
     * @throws APIException
     */
    public function update(
        string $sessionID,
        array|BedrockSessionUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockSessionUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['betas' => 'anthropic-beta'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/sessions/%1$s', $sessionID],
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
            )->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.sessions.update',
                    route: '/v1/sessions/{session_id}',
                    attributes: ['anthropic.session.id' => $sessionID],
                ),
            ),
            convert: ManagedAgentsBedrockSession::class,
        );
    }

    /**
     * @api
     *
     * List Sessions
     *
     * @param array{
     *   agentID?: string,
     *   agentVersion?: int,
     *   createdAtGt?: \DateTimeInterface,
     *   createdAtGte?: \DateTimeInterface,
     *   createdAtLt?: \DateTimeInterface,
     *   createdAtLte?: \DateTimeInterface,
     *   createdByMe?: bool,
     *   includeArchived?: bool,
     *   limit?: int,
     *   memoryStoreID?: string,
     *   order?: Order|value-of<Order>,
     *   page?: string,
     *   statuses?: list<Status|value-of<Status>>,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|BedrockSessionListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BidirectionalPageCursor<ManagedAgentsBedrockSessionListItem>>
     *
     * @throws APIException
     */
    public function list(
        array|BedrockSessionListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockSessionListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(
            [
                'agentID',
                'agentVersion',
                'createdAtGt',
                'createdAtGte',
                'createdAtLt',
                'createdAtLte',
                'createdByMe',
                'includeArchived',
                'limit',
                'memoryStoreID',
                'order',
                'page',
                'statuses',
            ],
        );

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/sessions',
            query: Util::array_transform_keys(
                array_intersect_key($parsed, $query_params),
                [
                    'agentID' => 'agent_id',
                    'agentVersion' => 'agent_version',
                    'createdAtGt' => 'created_at[gt]',
                    'createdAtGte' => 'created_at[gte]',
                    'createdAtLt' => 'created_at[lt]',
                    'createdAtLte' => 'created_at[lte]',
                    'createdByMe' => 'created_by_me',
                    'includeArchived' => 'include_archived',
                    'memoryStoreID' => 'memory_store_id',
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
            )->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.sessions.list',
                    route: '/v1/sessions',
                    query: [
                        'agent_id',
                        'agent_version',
                        'created_at[gt]',
                        'created_at[gte]',
                        'created_at[lt]',
                        'created_at[lte]',
                        'created_by_me',
                        'include_archived',
                        'limit',
                        'memory_store_id',
                        'order',
                        'page',
                        'statuses',
                    ],
                ),
            ),
            convert: ManagedAgentsBedrockSessionListItem::class,
            page: BidirectionalPageCursor::class,
        );
    }

    /**
     * @api
     *
     * Delete Session
     *
     * @param string $sessionID Unique identifier of the session to delete.
     * @param array{
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>
     * }|BedrockSessionDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaManagedAgentsDeletedSession>
     *
     * @throws APIException
     */
    public function delete(
        string $sessionID,
        array|BedrockSessionDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockSessionDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['v1/sessions/%1$s', $sessionID],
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
                    name: 'anthropic.sessions.delete',
                    route: '/v1/sessions/{session_id}',
                    attributes: ['anthropic.session.id' => $sessionID],
                ),
            ),
            convert: BetaManagedAgentsDeletedSession::class,
        );
    }

    /**
     * @api
     *
     * Archive Session
     *
     * @param string $sessionID Unique identifier of the session to archive.
     * @param array{
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>
     * }|BedrockSessionArchiveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsBedrockSession>
     *
     * @throws APIException
     */
    public function archive(
        string $sessionID,
        array|BedrockSessionArchiveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockSessionArchiveParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/sessions/%1$s/archive', $sessionID],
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
                    name: 'anthropic.sessions.archive',
                    route: '/v1/sessions/{session_id}/archive',
                    attributes: ['anthropic.session.id' => $sessionID],
                ),
            ),
            convert: ManagedAgentsBedrockSession::class,
        );
    }
}
