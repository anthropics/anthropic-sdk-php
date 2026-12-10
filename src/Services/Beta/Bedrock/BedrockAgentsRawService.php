<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Bedrock;

use Anthropic\Beta\Agents\BetaManagedAgentsAWSRoleExecutionIdentityParams;
use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\Agents\BedrockAgentArchiveParams;
use Anthropic\Beta\Bedrock\Agents\BedrockAgentCreateParams;
use Anthropic\Beta\Bedrock\Agents\BedrockAgentListParams;
use Anthropic\Beta\Bedrock\Agents\BedrockAgentRetrieveParams;
use Anthropic\Beta\Bedrock\Agents\BedrockAgentUpdateParams;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsAWSAgentCoreGatewayMCPServerParams;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgent;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentListItem;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockMultiagentCoordinatorParams;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\ApiCallInfo;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Bedrock\BedrockAgentsRawContract;

/**
 * @phpstan-import-type BetaManagedAgentsAWSRoleExecutionIdentityParamsShape from \Anthropic\Beta\Agents\BetaManagedAgentsAWSRoleExecutionIdentityParams
 * @phpstan-import-type ModelShape from \Anthropic\Beta\Bedrock\Agents\BedrockAgentCreateParams\Model
 * @phpstan-import-type ManagedAgentsAWSAgentCoreGatewayMCPServerParamsShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsAWSAgentCoreGatewayMCPServerParams
 * @phpstan-import-type ManagedAgentsBedrockMultiagentCoordinatorParamsShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockMultiagentCoordinatorParams
 * @phpstan-import-type ManagedAgentsSandboxSkillParamsShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsSandboxSkillParams
 * @phpstan-import-type ManagedAgentsBedrockAgentToolParamsShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentToolParams
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 * @phpstan-import-type ModelShape from \Anthropic\Beta\Bedrock\Agents\BedrockAgentUpdateParams\Model as ModelShape1
 */
final class BedrockAgentsRawService implements BedrockAgentsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Create Agent
     *
     * @param array{
     *   executionIdentity: BetaManagedAgentsAWSRoleExecutionIdentityParams|BetaManagedAgentsAWSRoleExecutionIdentityParamsShape,
     *   model: ModelShape,
     *   name: string,
     *   description?: string|null,
     *   mcpServers?: list<ManagedAgentsAWSAgentCoreGatewayMCPServerParams|ManagedAgentsAWSAgentCoreGatewayMCPServerParamsShape>|null,
     *   metadata?: array<string,string>,
     *   multiagent?: ManagedAgentsBedrockMultiagentCoordinatorParams|ManagedAgentsBedrockMultiagentCoordinatorParamsShape|null,
     *   skills?: list<ManagedAgentsSandboxSkillParamsShape>|null,
     *   system?: string|null,
     *   tools?: list<ManagedAgentsBedrockAgentToolParamsShape>|null,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|BedrockAgentCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsBedrockAgent>
     *
     * @throws APIException
     */
    public function create(
        array|BedrockAgentCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockAgentCreateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['betas' => 'anthropic-beta'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'v1/agents',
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
                    name: 'anthropic.agents.create',
                    route: '/v1/agents',
                    createdId: 'gen_ai.agent.id',
                ),
            ),
            convert: ManagedAgentsBedrockAgent::class,
        );
    }

    /**
     * @api
     *
     * Get Agent
     *
     * @param string $agentID Path param: Unique identifier of the agent to retrieve.
     * @param array{
     *   version?: int, betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>
     * }|BedrockAgentRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsBedrockAgent>
     *
     * @throws APIException
     */
    public function retrieve(
        string $agentID,
        array|BedrockAgentRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockAgentRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(['version']);

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/agents/%1$s', $agentID],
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
                    name: 'anthropic.agents.retrieve',
                    route: '/v1/agents/{agent_id}',
                    query: ['version'],
                    attributes: ['gen_ai.agent.id' => $agentID],
                ),
            ),
            convert: ManagedAgentsBedrockAgent::class,
        );
    }

    /**
     * @api
     *
     * Update Agent
     *
     * @param string $agentID Path param: Unique identifier of the agent to update.
     * @param array{
     *   description?: string|null,
     *   mcpServers?: list<ManagedAgentsAWSAgentCoreGatewayMCPServerParams|ManagedAgentsAWSAgentCoreGatewayMCPServerParamsShape>|null,
     *   metadata?: array<string,string|null>|null,
     *   model?: ModelShape1,
     *   multiagent?: ManagedAgentsBedrockMultiagentCoordinatorParams|ManagedAgentsBedrockMultiagentCoordinatorParamsShape|null,
     *   name?: string,
     *   skills?: list<ManagedAgentsSandboxSkillParamsShape>|null,
     *   system?: string|null,
     *   tools?: list<ManagedAgentsBedrockAgentToolParamsShape>|null,
     *   version?: int|null,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|BedrockAgentUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsBedrockAgent>
     *
     * @throws APIException
     */
    public function update(
        string $agentID,
        array|BedrockAgentUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockAgentUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['betas' => 'anthropic-beta'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/agents/%1$s', $agentID],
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
                    name: 'anthropic.agents.update',
                    route: '/v1/agents/{agent_id}',
                    attributes: ['gen_ai.agent.id' => $agentID],
                ),
            ),
            convert: ManagedAgentsBedrockAgent::class,
        );
    }

    /**
     * @api
     *
     * List Agents
     *
     * @param array{
     *   createdAtGte?: \DateTimeInterface,
     *   createdAtLte?: \DateTimeInterface,
     *   includeArchived?: bool,
     *   limit?: int,
     *   page?: string,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|BedrockAgentListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<ManagedAgentsBedrockAgentListItem>>
     *
     * @throws APIException
     */
    public function list(
        array|BedrockAgentListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockAgentListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(
            ['createdAtGte', 'createdAtLte', 'includeArchived', 'limit', 'page']
        );

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/agents',
            query: Util::array_transform_keys(
                array_intersect_key($parsed, $query_params),
                [
                    'createdAtGte' => 'created_at[gte]',
                    'createdAtLte' => 'created_at[lte]',
                    'includeArchived' => 'include_archived',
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
                    name: 'anthropic.agents.list',
                    route: '/v1/agents',
                    query: [
                        'created_at[gte]',
                        'created_at[lte]',
                        'include_archived',
                        'limit',
                        'page',
                    ],
                ),
            ),
            convert: ManagedAgentsBedrockAgentListItem::class,
            page: PageCursor::class,
        );
    }

    /**
     * @api
     *
     * Archive Agent
     *
     * @param string $agentID Unique identifier of the agent to archive.
     * @param array{
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>
     * }|BedrockAgentArchiveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<ManagedAgentsBedrockAgent>
     *
     * @throws APIException
     */
    public function archive(
        string $agentID,
        array|BedrockAgentArchiveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = BedrockAgentArchiveParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/agents/%1$s/archive', $agentID],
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
                    name: 'anthropic.agents.archive',
                    route: '/v1/agents/{agent_id}/archive',
                    attributes: ['gen_ai.agent.id' => $agentID],
                ),
            ),
            convert: ManagedAgentsBedrockAgent::class,
        );
    }
}
