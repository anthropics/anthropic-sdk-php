<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Bedrock;

use Anthropic\Beta\Agents\BetaManagedAgentsAWSRoleExecutionIdentityParams;
use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsAWSAgentCoreGatewayMCPServerParams;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgent;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentListItem;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockModelConfigParams;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockMultiagentCoordinatorParams;
use Anthropic\Client;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Bedrock\BedrockAgentsContract;
use Anthropic\Services\Beta\Bedrock\Agents\BedrockVersionsService;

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
final class BedrockAgentsService implements BedrockAgentsContract
{
    /**
     * @api
     */
    public BedrockAgentsRawService $raw;

    /**
     * @api
     */
    public BedrockVersionsService $versions;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new BedrockAgentsRawService($client);
        $this->versions = new BedrockVersionsService($client);
    }

    /**
     * @api
     *
     * Create Agent
     *
     * @param BetaManagedAgentsAWSRoleExecutionIdentityParams|BetaManagedAgentsAWSRoleExecutionIdentityParamsShape $executionIdentity Body param: The IAM role, in your account, that a session of this agent can take when its create-session request names no role (see the text of `execution_identity` on create session), as an object: `{"type": "aws_role", "role_arn": "<role ARN>"}`. This field is required: if a create-agent request names no role, or an empty one, Amazon Bedrock refuses it with a 400 error. The role cannot be set, changed or removed after the agent is created: a different role needs a new agent. This field does not limit the roles of the agent's sessions: a create-session request can name another role. It is not the execution role of the session's sandbox. Only a caller that signs in as an IAM role can send a role, so only such a caller can create an agent.
     * @param ModelShape $model Body param: Model identifier. Amazon Bedrock takes an inference profile ID, such as `us.anthropic.claude-sonnet-5-5`. The prefix of the ID, such as `us.`, `eu.` or `global.`, decides where the model runs. Amazon Bedrock refuses these with a 400 error: a Claude model name (`claude-sonnet-5-5`), an ID with no geography prefix (`anthropic.claude-sonnet-5-5`) and an inference profile ARN. Send the inference profile ID as a string, or as `id` in an object.
     * @param string $name Body param: Human-readable name for the agent.
     * @param string|null $description Body param: Description of what the agent does.
     * @param list<ManagedAgentsAWSAgentCoreGatewayMCPServerParams|ManagedAgentsAWSAgentCoreGatewayMCPServerParamsShape>|null $mcpServers Body param: MCP servers this agent connects to. Maximum 20. Names must be unique within the array. Every server must be referenced by an `mcp_toolset` in `tools`; unreferenced servers are rejected. Null is treated as an empty array.
     * @param array<string,string> $metadata Body param: Arbitrary key-value metadata. Maximum 16 pairs, keys up to 64 chars, values up to 512 chars.
     * @param ManagedAgentsBedrockMultiagentCoordinatorParams|ManagedAgentsBedrockMultiagentCoordinatorParamsShape|null $multiagent Body param: Multiagent orchestration configuration. Amazon Bedrock supports only the `coordinator` type: a request with any other type fails with a 400 error.
     * @param list<ManagedAgentsSandboxSkillParamsShape>|null $skills Body param: Folders of skills available to the agent. Maximum 20. Null is treated as an empty array.
     * @param string|null $system Body param: System prompt for the agent.
     * @param list<ManagedAgentsBedrockAgentToolParamsShape>|null $tools Body param: Tool configurations available to the agent. Maximum 128. Null is treated as an empty array. `web_fetch` and `web_search` are not supported on Amazon Bedrock: a `configs` entry that names either fails with a 400 error.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function create(
        BetaManagedAgentsAWSRoleExecutionIdentityParams|array $executionIdentity,
        string|ManagedAgentsBedrockModelConfigParams|array $model,
        string $name,
        ?string $description = null,
        ?array $mcpServers = null,
        ?array $metadata = null,
        ManagedAgentsBedrockMultiagentCoordinatorParams|array|null $multiagent = null,
        ?array $skills = null,
        ?string $system = null,
        ?array $tools = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): ManagedAgentsBedrockAgent {
        $params = Util::removeNulls(
            [
                'executionIdentity' => $executionIdentity,
                'model' => $model,
                'name' => $name,
                'description' => $description,
                'mcpServers' => $mcpServers,
                'metadata' => $metadata,
                'multiagent' => $multiagent,
                'skills' => $skills,
                'system' => $system,
                'tools' => $tools,
                'betas' => $betas,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Get Agent
     *
     * @param string $agentID Path param: Unique identifier of the agent to retrieve.
     * @param int $version Query param: Agent version. Omit for the most recent version. Must be at least 1 if specified.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $agentID,
        ?int $version = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): ManagedAgentsBedrockAgent {
        $params = Util::removeNulls(['version' => $version, 'betas' => $betas]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($agentID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Update Agent
     *
     * @param string $agentID Path param: Unique identifier of the agent to update.
     * @param string|null $description Body param: Description. Omit to preserve; send null to clear.
     * @param list<ManagedAgentsAWSAgentCoreGatewayMCPServerParams|ManagedAgentsAWSAgentCoreGatewayMCPServerParamsShape>|null $mcpServers Body param: MCP servers. Full replacement. Omit to preserve; send empty array or `null` to clear. Names must be unique. Maximum 20. Every server must be referenced by an `mcp_toolset` in the agent's resulting `tools`; unreferenced servers are rejected.
     * @param array<string,string|null>|null $metadata Body param: Changes to the metadata. Set a key to a string to add or replace it, or to null to delete it. Omit this field to keep the metadata as it is. Do not set the whole field to null. It does not clear the metadata: the service either ignores the null or fails the request with a 400 error and saves nothing. To clear the metadata, set each key to null. The stored metadata is limited to 16 keys (up to 64 characters each) with values up to 512 characters.
     * @param ModelShape1 $model Body param: Model identifier. Amazon Bedrock takes an inference profile ID, such as `us.anthropic.claude-sonnet-5-5`. The prefix of the ID, such as `us.`, `eu.` or `global.`, decides where the model runs. Amazon Bedrock refuses these with a 400 error: a Claude model name (`claude-sonnet-5-5`), an ID with no geography prefix (`anthropic.claude-sonnet-5-5`) and an inference profile ARN. Send the inference profile ID as a string, or as `id` in an object. Full replacement. Omit to preserve. Cannot be cleared.
     * @param ManagedAgentsBedrockMultiagentCoordinatorParams|ManagedAgentsBedrockMultiagentCoordinatorParamsShape|null $multiagent Body param: Multiagent orchestration configuration. Amazon Bedrock supports only the `coordinator` type: a request with any other type fails with a 400 error. Full replacement. Omit to preserve; send null to clear.
     * @param string $name Body param: Human-readable name. Must be non-empty. Omit to preserve. Cannot be cleared.
     * @param list<ManagedAgentsSandboxSkillParamsShape>|null $skills Body param: Folders of skills. Full replacement. Omit to preserve; send empty array or null to clear. Maximum 20.
     * @param string|null $system Body param: System prompt. Omit to preserve; send null to clear.
     * @param list<ManagedAgentsBedrockAgentToolParamsShape>|null $tools Body param: Tool configurations available to the agent. Full replacement. Omit to preserve; send empty array or null to clear. Maximum 128. `web_fetch` and `web_search` are not supported on Amazon Bedrock: a `configs` entry that names either fails with a 400 error.
     * @param int|null $version Body param: The agent's current version, used to prevent concurrent overwrites. Obtain this value from a create or retrieve response. Must be at least 1 if specified. When supplied, the request fails if it does not match the server's current version; omit, or send null, to apply the update unconditionally.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function update(
        string $agentID,
        ?string $description = null,
        ?array $mcpServers = null,
        ?array $metadata = null,
        string|ManagedAgentsBedrockModelConfigParams|array|null $model = null,
        ManagedAgentsBedrockMultiagentCoordinatorParams|array|null $multiagent = null,
        ?string $name = null,
        ?array $skills = null,
        ?string $system = null,
        ?array $tools = null,
        ?int $version = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): ManagedAgentsBedrockAgent {
        $params = Util::removeNulls(
            [
                'description' => $description,
                'mcpServers' => $mcpServers,
                'metadata' => $metadata,
                'model' => $model,
                'multiagent' => $multiagent,
                'name' => $name,
                'skills' => $skills,
                'system' => $system,
                'tools' => $tools,
                'version' => $version,
                'betas' => $betas,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($agentID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List Agents
     *
     * @param \DateTimeInterface $createdAtGte Query param: Return agents created at or after this time (inclusive).
     * @param \DateTimeInterface $createdAtLte Query param: Return agents created at or before this time (inclusive).
     * @param bool $includeArchived Query param: Include archived agents in results. Defaults to false.
     * @param int $limit Query param: Maximum results per page. Default 20, maximum 100.
     * @param string $page Query param: Opaque pagination cursor from a previous response.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @return PageCursor<ManagedAgentsBedrockAgentListItem>
     *
     * @throws APIException
     */
    public function list(
        ?\DateTimeInterface $createdAtGte = null,
        ?\DateTimeInterface $createdAtLte = null,
        ?bool $includeArchived = null,
        ?int $limit = null,
        ?string $page = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): PageCursor {
        $params = Util::removeNulls(
            [
                'createdAtGte' => $createdAtGte,
                'createdAtLte' => $createdAtLte,
                'includeArchived' => $includeArchived,
                'limit' => $limit,
                'page' => $page,
                'betas' => $betas,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Archive Agent
     *
     * @param string $agentID Unique identifier of the agent to archive.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function archive(
        string $agentID,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): ManagedAgentsBedrockAgent {
        $params = Util::removeNulls(['betas' => $betas]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->archive($agentID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
