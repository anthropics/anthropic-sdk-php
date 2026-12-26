<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions;

use Anthropic\Beta\Agents\BetaManagedAgentsModelConfig;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsAWSAgentCoreGatewayMCPServer;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentTool;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsSandboxSkill;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Resolved `agent` definition for a `session` on Amazon Bedrock. Snapshot of the `agent` at `session` creation time.
 *
 * @phpstan-import-type ManagedAgentsAWSAgentCoreGatewayMCPServerShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsAWSAgentCoreGatewayMCPServer
 * @phpstan-import-type BetaManagedAgentsModelConfigShape from \Anthropic\Beta\Agents\BetaManagedAgentsModelConfig
 * @phpstan-import-type ManagedAgentsBedrockSessionMultiagentCoordinatorShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionMultiagentCoordinator
 * @phpstan-import-type ManagedAgentsSandboxSkillShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsSandboxSkill
 * @phpstan-import-type ManagedAgentsBedrockAgentToolShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentTool
 * @phpstan-import-type ManagedAgentsSandboxSkillVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsSandboxSkill
 * @phpstan-import-type ManagedAgentsBedrockAgentToolVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentTool
 *
 * @phpstan-type ManagedAgentsBedrockSessionAgentShape = array{
 *   id: string,
 *   description: string|null,
 *   mcpServers: list<ManagedAgentsAWSAgentCoreGatewayMCPServer|ManagedAgentsAWSAgentCoreGatewayMCPServerShape>,
 *   model: BetaManagedAgentsModelConfig|BetaManagedAgentsModelConfigShape,
 *   multiagent: null|ManagedAgentsBedrockSessionMultiagentCoordinator|ManagedAgentsBedrockSessionMultiagentCoordinatorShape,
 *   name: string,
 *   skills: list<ManagedAgentsSandboxSkillShape>,
 *   system: string|null,
 *   tools: list<ManagedAgentsBedrockAgentToolShape>,
 *   type: 'agent',
 *   version: int,
 * }
 */
final class ManagedAgentsBedrockSessionAgent implements BaseModel
{
    /** @use SdkModel<ManagedAgentsBedrockSessionAgentShape> */
    use SdkModel;

    /** @var 'agent' $type */
    #[Required(type: new ConstantOf('agent'))]
    public string $type = 'agent';

    /**
     * Unique identifier of the agent.
     */
    #[Required]
    public string $id;

    /**
     * Description of what the agent does. Null if unset.
     */
    #[Required]
    public ?string $description;

    /**
     * MCP servers the agent connects to.
     *
     * @var list<ManagedAgentsAWSAgentCoreGatewayMCPServer> $mcpServers
     */
    #[Required(
        'mcp_servers',
        list: ManagedAgentsAWSAgentCoreGatewayMCPServer::class,
    )]
    public array $mcpServers;

    /**
     * Model the agent uses.
     */
    #[Required]
    public BetaManagedAgentsModelConfig $model;

    /**
     * Resolved multiagent orchestration configuration. Null when the agent is single-threaded.
     */
    #[Required]
    public ?ManagedAgentsBedrockSessionMultiagentCoordinator $multiagent;

    /**
     * Human-readable name of the agent.
     */
    #[Required]
    public string $name;

    /**
     * Folders of skills available to the agent, with `{session_id}` filled in.
     *
     * @var list<ManagedAgentsSandboxSkillVariants> $skills
     */
    #[Required(list: ManagedAgentsSandboxSkill::class)]
    public array $skills;

    /**
     * System prompt. Null if unset.
     */
    #[Required]
    public ?string $system;

    /**
     * Tool configurations available to the agent.
     *
     * @var list<ManagedAgentsBedrockAgentToolVariants> $tools
     */
    #[Required(list: ManagedAgentsBedrockAgentTool::class)]
    public array $tools;

    /**
     * Version of the agent the session was created from.
     */
    #[Required]
    public int $version;

    /**
     * `new ManagedAgentsBedrockSessionAgent()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsBedrockSessionAgent::with(
     *   id: ...,
     *   description: ...,
     *   mcpServers: ...,
     *   model: ...,
     *   multiagent: ...,
     *   name: ...,
     *   skills: ...,
     *   system: ...,
     *   tools: ...,
     *   version: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsBedrockSessionAgent())
     *   ->withID(...)
     *   ->withDescription(...)
     *   ->withMCPServers(...)
     *   ->withModel(...)
     *   ->withMultiagent(...)
     *   ->withName(...)
     *   ->withSkills(...)
     *   ->withSystem(...)
     *   ->withTools(...)
     *   ->withVersion(...)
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
     * @param list<ManagedAgentsAWSAgentCoreGatewayMCPServer|ManagedAgentsAWSAgentCoreGatewayMCPServerShape> $mcpServers
     * @param BetaManagedAgentsModelConfig|BetaManagedAgentsModelConfigShape $model
     * @param ManagedAgentsBedrockSessionMultiagentCoordinator|ManagedAgentsBedrockSessionMultiagentCoordinatorShape|null $multiagent
     * @param list<ManagedAgentsSandboxSkillShape> $skills
     * @param list<ManagedAgentsBedrockAgentToolShape> $tools
     */
    public static function with(
        string $id,
        ?string $description,
        array $mcpServers,
        BetaManagedAgentsModelConfig|array $model,
        ManagedAgentsBedrockSessionMultiagentCoordinator|array|null $multiagent,
        string $name,
        array $skills,
        ?string $system,
        array $tools,
        int $version,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['description'] = $description;
        $self['mcpServers'] = $mcpServers;
        $self['model'] = $model;
        $self['multiagent'] = $multiagent;
        $self['name'] = $name;
        $self['skills'] = $skills;
        $self['system'] = $system;
        $self['tools'] = $tools;
        $self['version'] = $version;

        return $self;
    }

    /**
     * Unique identifier of the agent.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Description of what the agent does. Null if unset.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * MCP servers the agent connects to.
     *
     * @param list<ManagedAgentsAWSAgentCoreGatewayMCPServer|ManagedAgentsAWSAgentCoreGatewayMCPServerShape> $mcpServers
     */
    public function withMCPServers(array $mcpServers): self
    {
        $self = clone $this;
        $self['mcpServers'] = $mcpServers;

        return $self;
    }

    /**
     * Model the agent uses.
     *
     * @param BetaManagedAgentsModelConfig|BetaManagedAgentsModelConfigShape $model
     */
    public function withModel(BetaManagedAgentsModelConfig|array $model): self
    {
        $self = clone $this;
        $self['model'] = $model;

        return $self;
    }

    /**
     * Resolved multiagent orchestration configuration. Null when the agent is single-threaded.
     *
     * @param ManagedAgentsBedrockSessionMultiagentCoordinator|ManagedAgentsBedrockSessionMultiagentCoordinatorShape|null $multiagent
     */
    public function withMultiagent(
        ManagedAgentsBedrockSessionMultiagentCoordinator|array|null $multiagent
    ): self {
        $self = clone $this;
        $self['multiagent'] = $multiagent;

        return $self;
    }

    /**
     * Human-readable name of the agent.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Folders of skills available to the agent, with `{session_id}` filled in.
     *
     * @param list<ManagedAgentsSandboxSkillShape> $skills
     */
    public function withSkills(array $skills): self
    {
        $self = clone $this;
        $self['skills'] = $skills;

        return $self;
    }

    /**
     * System prompt. Null if unset.
     */
    public function withSystem(?string $system): self
    {
        $self = clone $this;
        $self['system'] = $system;

        return $self;
    }

    /**
     * Tool configurations available to the agent.
     *
     * @param list<ManagedAgentsBedrockAgentToolShape> $tools
     */
    public function withTools(array $tools): self
    {
        $self = clone $this;
        $self['tools'] = $tools;

        return $self;
    }

    /**
     * @param 'agent' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * Version of the agent the session was created from.
     */
    public function withVersion(int $version): self
    {
        $self = clone $this;
        $self['version'] = $version;

        return $self;
    }
}
