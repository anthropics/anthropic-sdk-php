<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions;

use Anthropic\Beta\Bedrock\Agents\ManagedAgentsAWSAgentCoreGatewayMCPServerParams;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentToolParams;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockModelConfigParams;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsSandboxSkillParams;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Reference to an `agent` plus optional configuration overrides. Each provided field replaces the agent's value for this session; the agent resource is unchanged.
 *
 * @phpstan-import-type ManagedAgentsAWSAgentCoreGatewayMCPServerParamsShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsAWSAgentCoreGatewayMCPServerParams
 * @phpstan-import-type ModelShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockAgentWithOverridesParams\Model
 * @phpstan-import-type ManagedAgentsSandboxSkillParamsShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsSandboxSkillParams
 * @phpstan-import-type ManagedAgentsBedrockAgentToolParamsShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentToolParams
 * @phpstan-import-type ModelVariants from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockAgentWithOverridesParams\Model
 * @phpstan-import-type ManagedAgentsSandboxSkillParamsVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsSandboxSkillParams
 * @phpstan-import-type ManagedAgentsBedrockAgentToolParamsVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentToolParams
 *
 * @phpstan-type ManagedAgentsBedrockAgentWithOverridesParamsShape = array{
 *   id: string,
 *   type: 'agent_with_overrides',
 *   mcpServers?: list<ManagedAgentsAWSAgentCoreGatewayMCPServerParams|ManagedAgentsAWSAgentCoreGatewayMCPServerParamsShape>|null,
 *   model?: ModelShape|null,
 *   skills?: list<ManagedAgentsSandboxSkillParamsShape>|null,
 *   system?: string|null,
 *   tools?: list<ManagedAgentsBedrockAgentToolParamsShape>|null,
 *   version?: int|null,
 * }
 */
final class ManagedAgentsBedrockAgentWithOverridesParams implements BaseModel
{
    /** @use SdkModel<ManagedAgentsBedrockAgentWithOverridesParamsShape> */
    use SdkModel;

    /** @var 'agent_with_overrides' $type */
    #[Required(type: new ConstantOf('agent_with_overrides'))]
    public string $type = 'agent_with_overrides';

    /**
     * The `agent` ID.
     */
    #[Required]
    public string $id;

    /**
     * Replacement MCP server list. Full replacement: the provided array becomes the MCP servers. Send an empty array or null to clear; omit to preserve the agent's servers. Maximum 20.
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
     * Replacement model. Amazon Bedrock takes an inference profile ID, such as `us.anthropic.claude-sonnet-5-5`. The prefix of the ID, such as `us.`, `eu.` or `global.`, decides where the model runs. Amazon Bedrock refuses these with a 400 error: a Claude model name (`claude-sonnet-5-5`), an ID with no geography prefix (`anthropic.claude-sonnet-5-5`) and an inference profile ARN. Send the inference profile ID as a string, or as `id` in an object. Omit to use the agent's model.
     *
     * @var ModelVariants|null $model
     */
    #[Optional]
    public string|ManagedAgentsBedrockModelConfigParams|null $model;

    /**
     * Replacement list of skills folders. Full replacement: the provided array becomes the skills. Send an empty array or null to clear; omit to preserve the agent's skills. Maximum 20.
     *
     * @var list<ManagedAgentsSandboxSkillParamsVariants>|null $skills
     */
    #[Optional(list: ManagedAgentsSandboxSkillParams::class, nullable: true)]
    public ?array $skills;

    /**
     * Replacement system prompt. Up to 100,000 characters. Set to null to clear the agent's system prompt; omit to preserve it.
     */
    #[Optional(nullable: true)]
    public ?string $system;

    /**
     * Replacement tool list. Full replacement: the provided array becomes the tool configuration. Send an empty array or null to clear; omit to preserve the agent's tools. Maximum 128. `web_fetch` and `web_search` are not supported on Amazon Bedrock: a `configs` entry that names either fails with a 400 error.
     *
     * @var list<ManagedAgentsBedrockAgentToolParamsVariants>|null $tools
     */
    #[Optional(
        list: ManagedAgentsBedrockAgentToolParams::class,
        nullable: true,
    )]
    public ?array $tools;

    /**
     * The specific `agent` version to use. Omit, or send null, to use the latest version.
     */
    #[Optional(nullable: true)]
    public ?int $version;

    /**
     * `new ManagedAgentsBedrockAgentWithOverridesParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsBedrockAgentWithOverridesParams::with(id: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsBedrockAgentWithOverridesParams())->withID(...)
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
     * @param list<ManagedAgentsAWSAgentCoreGatewayMCPServerParams|ManagedAgentsAWSAgentCoreGatewayMCPServerParamsShape>|null $mcpServers
     * @param ModelShape|null $model
     * @param list<ManagedAgentsSandboxSkillParamsShape>|null $skills
     * @param list<ManagedAgentsBedrockAgentToolParamsShape>|null $tools
     */
    public static function with(
        string $id,
        ?array $mcpServers = null,
        string|ManagedAgentsBedrockModelConfigParams|array|null $model = null,
        ?array $skills = null,
        ?string $system = null,
        ?array $tools = null,
        ?int $version = null,
    ): self {
        $self = new self;

        $self['id'] = $id;

        null !== $mcpServers && $self['mcpServers'] = $mcpServers;
        null !== $model && $self['model'] = $model;
        null !== $skills && $self['skills'] = $skills;
        null !== $system && $self['system'] = $system;
        null !== $tools && $self['tools'] = $tools;
        null !== $version && $self['version'] = $version;

        return $self;
    }

    /**
     * The `agent` ID.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * @param 'agent_with_overrides' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * Replacement MCP server list. Full replacement: the provided array becomes the MCP servers. Send an empty array or null to clear; omit to preserve the agent's servers. Maximum 20.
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
     * Replacement model. Amazon Bedrock takes an inference profile ID, such as `us.anthropic.claude-sonnet-5-5`. The prefix of the ID, such as `us.`, `eu.` or `global.`, decides where the model runs. Amazon Bedrock refuses these with a 400 error: a Claude model name (`claude-sonnet-5-5`), an ID with no geography prefix (`anthropic.claude-sonnet-5-5`) and an inference profile ARN. Send the inference profile ID as a string, or as `id` in an object. Omit to use the agent's model.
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
     * Replacement list of skills folders. Full replacement: the provided array becomes the skills. Send an empty array or null to clear; omit to preserve the agent's skills. Maximum 20.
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
     * Replacement system prompt. Up to 100,000 characters. Set to null to clear the agent's system prompt; omit to preserve it.
     */
    public function withSystem(?string $system): self
    {
        $self = clone $this;
        $self['system'] = $system;

        return $self;
    }

    /**
     * Replacement tool list. Full replacement: the provided array becomes the tool configuration. Send an empty array or null to clear; omit to preserve the agent's tools. Maximum 128. `web_fetch` and `web_search` are not supported on Amazon Bedrock: a `configs` entry that names either fails with a 400 error.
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
     * The specific `agent` version to use. Omit, or send null, to use the latest version.
     */
    public function withVersion(?int $version): self
    {
        $self = clone $this;
        $self['version'] = $version;

        return $self;
    }
}
