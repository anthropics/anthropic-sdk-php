<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Beta\Agents\BetaManagedAgentsAWSRoleExecutionIdentityParams;
use Anthropic\Beta\AnthropicBeta;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Create Agent
 *
 * @see Anthropic\Services\Beta\Bedrock\BedrockAgentsService::create()
 *
 * @phpstan-import-type BetaManagedAgentsAWSRoleExecutionIdentityParamsShape from \Anthropic\Beta\Agents\BetaManagedAgentsAWSRoleExecutionIdentityParams
 * @phpstan-import-type ModelShape from \Anthropic\Beta\Bedrock\Agents\BedrockAgentCreateParams\Model
 * @phpstan-import-type ManagedAgentsAWSAgentCoreGatewayMCPServerParamsShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsAWSAgentCoreGatewayMCPServerParams
 * @phpstan-import-type ManagedAgentsBedrockMultiagentCoordinatorParamsShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockMultiagentCoordinatorParams
 * @phpstan-import-type ManagedAgentsSandboxSkillParamsShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsSandboxSkillParams
 * @phpstan-import-type ManagedAgentsBedrockAgentToolParamsShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentToolParams
 * @phpstan-import-type ModelVariants from \Anthropic\Beta\Bedrock\Agents\BedrockAgentCreateParams\Model
 * @phpstan-import-type ManagedAgentsSandboxSkillParamsVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsSandboxSkillParams
 * @phpstan-import-type ManagedAgentsBedrockAgentToolParamsVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentToolParams
 *
 * @phpstan-type BedrockAgentCreateParamsShape = array{
 *   executionIdentity: BetaManagedAgentsAWSRoleExecutionIdentityParams|BetaManagedAgentsAWSRoleExecutionIdentityParamsShape,
 *   model: ModelShape,
 *   name: string,
 *   description?: string|null,
 *   mcpServers?: list<ManagedAgentsAWSAgentCoreGatewayMCPServerParams|ManagedAgentsAWSAgentCoreGatewayMCPServerParamsShape>|null,
 *   metadata?: array<string,string>|null,
 *   multiagent?: null|ManagedAgentsBedrockMultiagentCoordinatorParams|ManagedAgentsBedrockMultiagentCoordinatorParamsShape,
 *   skills?: list<ManagedAgentsSandboxSkillParamsShape>|null,
 *   system?: string|null,
 *   tools?: list<ManagedAgentsBedrockAgentToolParamsShape>|null,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class BedrockAgentCreateParams implements BaseModel
{
    /** @use SdkModel<BedrockAgentCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The IAM role, in your account, that a session of this agent can take when its create-session request names no role (see the text of `execution_identity` on create session), as an object: `{"type": "aws_role", "role_arn": "<role ARN>"}`. This field is required: if a create-agent request names no role, or an empty one, Amazon Bedrock refuses it with a 400 error. The role cannot be set, changed or removed after the agent is created: a different role needs a new agent. This field does not limit the roles of the agent's sessions: a create-session request can name another role. It is not the execution role of the session's sandbox. Only a caller that signs in as an IAM role can send a role, so only such a caller can create an agent.
     */
    #[Required('execution_identity')]
    public BetaManagedAgentsAWSRoleExecutionIdentityParams $executionIdentity;

    /**
     * Model identifier. Amazon Bedrock takes an inference profile ID, such as `us.anthropic.claude-sonnet-5-5`. The prefix of the ID, such as `us.`, `eu.` or `global.`, decides where the model runs. Amazon Bedrock refuses these with a 400 error: a Claude model name (`claude-sonnet-5-5`), an ID with no geography prefix (`anthropic.claude-sonnet-5-5`) and an inference profile ARN. Send the inference profile ID as a string, or as `id` in an object.
     *
     * @var ModelVariants $model
     */
    #[Required]
    public string|ManagedAgentsBedrockModelConfigParams $model;

    /**
     * Human-readable name for the agent.
     */
    #[Required]
    public string $name;

    /**
     * Description of what the agent does.
     */
    #[Optional(nullable: true)]
    public ?string $description;

    /**
     * MCP servers this agent connects to. Maximum 20. Names must be unique within the array. Every server must be referenced by an `mcp_toolset` in `tools`; unreferenced servers are rejected. Null is treated as an empty array.
     *
     * @var list<ManagedAgentsAWSAgentCoreGatewayMCPServerParams>|null $mcpServers
     */
    #[Optional(
        'mcp_servers',
        list: ManagedAgentsAWSAgentCoreGatewayMCPServerParams::class,
        nullable: true,
    )]
    public ?array $mcpServers;

    /**
     * Arbitrary key-value metadata. Maximum 16 pairs, keys up to 64 chars, values up to 512 chars.
     *
     * @var array<string,string>|null $metadata
     */
    #[Optional(map: 'string')]
    public ?array $metadata;

    /**
     * Multiagent orchestration configuration. Amazon Bedrock supports only the `coordinator` type: a request with any other type fails with a 400 error.
     */
    #[Optional(nullable: true)]
    public ?ManagedAgentsBedrockMultiagentCoordinatorParams $multiagent;

    /**
     * Folders of skills available to the agent. Maximum 20. Null is treated as an empty array.
     *
     * @var list<ManagedAgentsSandboxSkillParamsVariants>|null $skills
     */
    #[Optional(list: ManagedAgentsSandboxSkillParams::class, nullable: true)]
    public ?array $skills;

    /**
     * System prompt for the agent.
     */
    #[Optional(nullable: true)]
    public ?string $system;

    /**
     * Tool configurations available to the agent. Maximum 128. Null is treated as an empty array. `web_fetch` and `web_search` are not supported on Amazon Bedrock: a `configs` entry that names either fails with a 400 error.
     *
     * @var list<ManagedAgentsBedrockAgentToolParamsVariants>|null $tools
     */
    #[Optional(
        list: ManagedAgentsBedrockAgentToolParams::class,
        nullable: true,
    )]
    public ?array $tools;

    /**
     * This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     *
     * @var list<string|value-of<AnthropicBeta>>|null $betas
     */
    #[Optional(list: AnthropicBeta::class)]
    public ?array $betas;

    /**
     * `new BedrockAgentCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BedrockAgentCreateParams::with(executionIdentity: ..., model: ..., name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BedrockAgentCreateParams())
     *   ->withExecutionIdentity(...)
     *   ->withModel(...)
     *   ->withName(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param BetaManagedAgentsAWSRoleExecutionIdentityParams|BetaManagedAgentsAWSRoleExecutionIdentityParamsShape $executionIdentity
     * @param ModelShape $model
     * @param list<ManagedAgentsAWSAgentCoreGatewayMCPServerParams|ManagedAgentsAWSAgentCoreGatewayMCPServerParamsShape>|null $mcpServers
     * @param array<string,string>|null $metadata
     * @param ManagedAgentsBedrockMultiagentCoordinatorParams|ManagedAgentsBedrockMultiagentCoordinatorParamsShape|null $multiagent
     * @param list<ManagedAgentsSandboxSkillParamsShape>|null $skills
     * @param list<ManagedAgentsBedrockAgentToolParamsShape>|null $tools
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(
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
    ): self {
        $self = new self;

        $self['executionIdentity'] = $executionIdentity;
        $self['model'] = $model;
        $self['name'] = $name;

        null !== $description && $self['description'] = $description;
        null !== $mcpServers && $self['mcpServers'] = $mcpServers;
        null !== $metadata && $self['metadata'] = $metadata;
        null !== $multiagent && $self['multiagent'] = $multiagent;
        null !== $skills && $self['skills'] = $skills;
        null !== $system && $self['system'] = $system;
        null !== $tools && $self['tools'] = $tools;
        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * The IAM role, in your account, that a session of this agent can take when its create-session request names no role (see the text of `execution_identity` on create session), as an object: `{"type": "aws_role", "role_arn": "<role ARN>"}`. This field is required: if a create-agent request names no role, or an empty one, Amazon Bedrock refuses it with a 400 error. The role cannot be set, changed or removed after the agent is created: a different role needs a new agent. This field does not limit the roles of the agent's sessions: a create-session request can name another role. It is not the execution role of the session's sandbox. Only a caller that signs in as an IAM role can send a role, so only such a caller can create an agent.
     *
     * @param BetaManagedAgentsAWSRoleExecutionIdentityParams|BetaManagedAgentsAWSRoleExecutionIdentityParamsShape $executionIdentity
     */
    public function withExecutionIdentity(
        BetaManagedAgentsAWSRoleExecutionIdentityParams|array $executionIdentity
    ): self {
        $self = clone $this;
        $self['executionIdentity'] = $executionIdentity;

        return $self;
    }

    /**
     * Model identifier. Amazon Bedrock takes an inference profile ID, such as `us.anthropic.claude-sonnet-5-5`. The prefix of the ID, such as `us.`, `eu.` or `global.`, decides where the model runs. Amazon Bedrock refuses these with a 400 error: a Claude model name (`claude-sonnet-5-5`), an ID with no geography prefix (`anthropic.claude-sonnet-5-5`) and an inference profile ARN. Send the inference profile ID as a string, or as `id` in an object.
     *
     * @param ModelShape $model
     */
    public function withModel(
        string|ManagedAgentsBedrockModelConfigParams|array $model
    ): self {
        $self = clone $this;
        $self['model'] = $model;

        return $self;
    }

    /**
     * Human-readable name for the agent.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Description of what the agent does.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * MCP servers this agent connects to. Maximum 20. Names must be unique within the array. Every server must be referenced by an `mcp_toolset` in `tools`; unreferenced servers are rejected. Null is treated as an empty array.
     *
     * @param list<ManagedAgentsAWSAgentCoreGatewayMCPServerParams|ManagedAgentsAWSAgentCoreGatewayMCPServerParamsShape>|null $mcpServers
     */
    public function withMCPServers(?array $mcpServers): self
    {
        $self = clone $this;
        $self['mcpServers'] = $mcpServers;

        return $self;
    }

    /**
     * Arbitrary key-value metadata. Maximum 16 pairs, keys up to 64 chars, values up to 512 chars.
     *
     * @param array<string,string> $metadata
     */
    public function withMetadata(array $metadata): self
    {
        $self = clone $this;
        $self['metadata'] = $metadata;

        return $self;
    }

    /**
     * Multiagent orchestration configuration. Amazon Bedrock supports only the `coordinator` type: a request with any other type fails with a 400 error.
     *
     * @param ManagedAgentsBedrockMultiagentCoordinatorParams|ManagedAgentsBedrockMultiagentCoordinatorParamsShape|null $multiagent
     */
    public function withMultiagent(
        ManagedAgentsBedrockMultiagentCoordinatorParams|array|null $multiagent
    ): self {
        $self = clone $this;
        $self['multiagent'] = $multiagent;

        return $self;
    }

    /**
     * Folders of skills available to the agent. Maximum 20. Null is treated as an empty array.
     *
     * @param list<ManagedAgentsSandboxSkillParamsShape>|null $skills
     */
    public function withSkills(?array $skills): self
    {
        $self = clone $this;
        $self['skills'] = $skills;

        return $self;
    }

    /**
     * System prompt for the agent.
     */
    public function withSystem(?string $system): self
    {
        $self = clone $this;
        $self['system'] = $system;

        return $self;
    }

    /**
     * Tool configurations available to the agent. Maximum 128. Null is treated as an empty array. `web_fetch` and `web_search` are not supported on Amazon Bedrock: a `configs` entry that names either fails with a 400 error.
     *
     * @param list<ManagedAgentsBedrockAgentToolParamsShape>|null $tools
     */
    public function withTools(?array $tools): self
    {
        $self = clone $this;
        $self['tools'] = $tools;

        return $self;
    }

    /**
     * This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     *
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas
     */
    public function withBetas(array $betas): self
    {
        $self = clone $this;
        $self['betas'] = $betas;

        return $self;
    }
}
