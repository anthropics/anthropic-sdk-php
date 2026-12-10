<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\MapOf;

/**
 * Update Agent
 *
 * @see Anthropic\Services\Beta\Bedrock\BedrockAgentsService::update()
 *
 * @phpstan-import-type ManagedAgentsAWSAgentCoreGatewayMCPServerParamsShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsAWSAgentCoreGatewayMCPServerParams
 * @phpstan-import-type ModelShape from \Anthropic\Beta\Bedrock\Agents\BedrockAgentUpdateParams\Model
 * @phpstan-import-type ManagedAgentsBedrockMultiagentCoordinatorParamsShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockMultiagentCoordinatorParams
 * @phpstan-import-type ManagedAgentsSandboxSkillParamsShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsSandboxSkillParams
 * @phpstan-import-type ManagedAgentsBedrockAgentToolParamsShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentToolParams
 * @phpstan-import-type ModelVariants from \Anthropic\Beta\Bedrock\Agents\BedrockAgentUpdateParams\Model
 * @phpstan-import-type ManagedAgentsSandboxSkillParamsVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsSandboxSkillParams
 * @phpstan-import-type ManagedAgentsBedrockAgentToolParamsVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentToolParams
 *
 * @phpstan-type BedrockAgentUpdateParamsShape = array{
 *   description?: string|null,
 *   mcpServers?: list<ManagedAgentsAWSAgentCoreGatewayMCPServerParams|ManagedAgentsAWSAgentCoreGatewayMCPServerParamsShape>|null,
 *   metadata?: array<string,string|null>|null,
 *   model?: ModelShape|null,
 *   multiagent?: null|ManagedAgentsBedrockMultiagentCoordinatorParams|ManagedAgentsBedrockMultiagentCoordinatorParamsShape,
 *   name?: string|null,
 *   skills?: list<ManagedAgentsSandboxSkillParamsShape>|null,
 *   system?: string|null,
 *   tools?: list<ManagedAgentsBedrockAgentToolParamsShape>|null,
 *   version?: int|null,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class BedrockAgentUpdateParams implements BaseModel
{
    /** @use SdkModel<BedrockAgentUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Description. Omit to preserve; send null to clear.
     */
    #[Optional(nullable: true)]
    public ?string $description;

    /**
     * MCP servers. Full replacement. Omit to preserve; send empty array or `null` to clear. Names must be unique. Maximum 20. Every server must be referenced by an `mcp_toolset` in the agent's resulting `tools`; unreferenced servers are rejected.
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
     * Changes to the metadata. Set a key to a string to add or replace it, or to null to delete it. Omit this field to keep the metadata as it is. Do not set the whole field to null. It does not clear the metadata: the service either ignores the null or fails the request with a 400 error and saves nothing. To clear the metadata, set each key to null. The stored metadata is limited to 16 keys (up to 64 characters each) with values up to 512 characters.
     *
     * @var array<string,string|null>|null $metadata
     */
    #[Optional(type: new MapOf('string', nullable: true), nullable: true)]
    public ?array $metadata;

    /**
     * Model identifier. Amazon Bedrock takes an inference profile ID, such as `us.anthropic.claude-sonnet-5-5`. The prefix of the ID, such as `us.`, `eu.` or `global.`, decides where the model runs. Amazon Bedrock refuses these with a 400 error: a Claude model name (`claude-sonnet-5-5`), an ID with no geography prefix (`anthropic.claude-sonnet-5-5`) and an inference profile ARN. Send the inference profile ID as a string, or as `id` in an object. Full replacement. Omit to preserve. Cannot be cleared.
     *
     * @var ModelVariants|null $model
     */
    #[Optional]
    public string|ManagedAgentsBedrockModelConfigParams|null $model;

    /**
     * Multiagent orchestration configuration. Amazon Bedrock supports only the `coordinator` type: a request with any other type fails with a 400 error. Full replacement. Omit to preserve; send null to clear.
     */
    #[Optional(nullable: true)]
    public ?ManagedAgentsBedrockMultiagentCoordinatorParams $multiagent;

    /**
     * Human-readable name. Must be non-empty. Omit to preserve. Cannot be cleared.
     */
    #[Optional]
    public ?string $name;

    /**
     * Folders of skills. Full replacement. Omit to preserve; send empty array or null to clear. Maximum 20.
     *
     * @var list<ManagedAgentsSandboxSkillParamsVariants>|null $skills
     */
    #[Optional(list: ManagedAgentsSandboxSkillParams::class, nullable: true)]
    public ?array $skills;

    /**
     * System prompt. Omit to preserve; send null to clear.
     */
    #[Optional(nullable: true)]
    public ?string $system;

    /**
     * Tool configurations available to the agent. Full replacement. Omit to preserve; send empty array or null to clear. Maximum 128. `web_fetch` and `web_search` are not supported on Amazon Bedrock: a `configs` entry that names either fails with a 400 error.
     *
     * @var list<ManagedAgentsBedrockAgentToolParamsVariants>|null $tools
     */
    #[Optional(
        list: ManagedAgentsBedrockAgentToolParams::class,
        nullable: true,
    )]
    public ?array $tools;

    /**
     * The agent's current version, used to prevent concurrent overwrites. Obtain this value from a create or retrieve response. Must be at least 1 if specified. When supplied, the request fails if it does not match the server's current version; omit, or send null, to apply the update unconditionally.
     */
    #[Optional(nullable: true)]
    public ?int $version;

    /**
     * This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     *
     * @var list<string|value-of<AnthropicBeta>>|null $betas
     */
    #[Optional(list: AnthropicBeta::class)]
    public ?array $betas;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<ManagedAgentsAWSAgentCoreGatewayMCPServerParams|ManagedAgentsAWSAgentCoreGatewayMCPServerParamsShape>|null $mcpServers
     * @param array<string,string|null>|null $metadata
     * @param ModelShape|null $model
     * @param ManagedAgentsBedrockMultiagentCoordinatorParams|ManagedAgentsBedrockMultiagentCoordinatorParamsShape|null $multiagent
     * @param list<ManagedAgentsSandboxSkillParamsShape>|null $skills
     * @param list<ManagedAgentsBedrockAgentToolParamsShape>|null $tools
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(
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
    ): self {
        $self = new self;

        null !== $description && $self['description'] = $description;
        null !== $mcpServers && $self['mcpServers'] = $mcpServers;
        null !== $metadata && $self['metadata'] = $metadata;
        null !== $model && $self['model'] = $model;
        null !== $multiagent && $self['multiagent'] = $multiagent;
        null !== $name && $self['name'] = $name;
        null !== $skills && $self['skills'] = $skills;
        null !== $system && $self['system'] = $system;
        null !== $tools && $self['tools'] = $tools;
        null !== $version && $self['version'] = $version;
        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * Description. Omit to preserve; send null to clear.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * MCP servers. Full replacement. Omit to preserve; send empty array or `null` to clear. Names must be unique. Maximum 20. Every server must be referenced by an `mcp_toolset` in the agent's resulting `tools`; unreferenced servers are rejected.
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
     * Changes to the metadata. Set a key to a string to add or replace it, or to null to delete it. Omit this field to keep the metadata as it is. Do not set the whole field to null. It does not clear the metadata: the service either ignores the null or fails the request with a 400 error and saves nothing. To clear the metadata, set each key to null. The stored metadata is limited to 16 keys (up to 64 characters each) with values up to 512 characters.
     *
     * @param array<string,string|null>|null $metadata
     */
    public function withMetadata(?array $metadata): self
    {
        $self = clone $this;
        $self['metadata'] = $metadata;

        return $self;
    }

    /**
     * Model identifier. Amazon Bedrock takes an inference profile ID, such as `us.anthropic.claude-sonnet-5-5`. The prefix of the ID, such as `us.`, `eu.` or `global.`, decides where the model runs. Amazon Bedrock refuses these with a 400 error: a Claude model name (`claude-sonnet-5-5`), an ID with no geography prefix (`anthropic.claude-sonnet-5-5`) and an inference profile ARN. Send the inference profile ID as a string, or as `id` in an object. Full replacement. Omit to preserve. Cannot be cleared.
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
     * Multiagent orchestration configuration. Amazon Bedrock supports only the `coordinator` type: a request with any other type fails with a 400 error. Full replacement. Omit to preserve; send null to clear.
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
     * Human-readable name. Must be non-empty. Omit to preserve. Cannot be cleared.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Folders of skills. Full replacement. Omit to preserve; send empty array or null to clear. Maximum 20.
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
     * System prompt. Omit to preserve; send null to clear.
     */
    public function withSystem(?string $system): self
    {
        $self = clone $this;
        $self['system'] = $system;

        return $self;
    }

    /**
     * Tool configurations available to the agent. Full replacement. Omit to preserve; send empty array or null to clear. Maximum 128. `web_fetch` and `web_search` are not supported on Amazon Bedrock: a `configs` entry that names either fails with a 400 error.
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
     * The agent's current version, used to prevent concurrent overwrites. Obtain this value from a create or retrieve response. Must be at least 1 if specified. When supplied, the request fails if it does not match the server's current version; omit, or send null, to apply the update unconditionally.
     */
    public function withVersion(?int $version): self
    {
        $self = clone $this;
        $self['version'] = $version;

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
