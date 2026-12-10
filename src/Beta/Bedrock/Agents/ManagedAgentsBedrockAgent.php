<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Beta\Agents\BetaManagedAgentsAWSRoleExecutionIdentity;
use Anthropic\Beta\Agents\BetaManagedAgentsModelConfig;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A Managed Agents `agent` on Amazon Bedrock.
 *
 * @phpstan-import-type ManagedAgentsCallerIdentityShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity
 * @phpstan-import-type ManagedAgentsAWSAgentCoreGatewayMCPServerShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsAWSAgentCoreGatewayMCPServer
 * @phpstan-import-type BetaManagedAgentsModelConfigShape from \Anthropic\Beta\Agents\BetaManagedAgentsModelConfig
 * @phpstan-import-type ManagedAgentsBedrockMultiagentCoordinatorShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockMultiagentCoordinator
 * @phpstan-import-type ManagedAgentsSandboxSkillShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsSandboxSkill
 * @phpstan-import-type ManagedAgentsBedrockAgentToolShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentTool
 * @phpstan-import-type BetaManagedAgentsAWSRoleExecutionIdentityShape from \Anthropic\Beta\Agents\BetaManagedAgentsAWSRoleExecutionIdentity
 * @phpstan-import-type ManagedAgentsCallerIdentityVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity
 * @phpstan-import-type ManagedAgentsSandboxSkillVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsSandboxSkill
 * @phpstan-import-type ManagedAgentsBedrockAgentToolVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentTool
 *
 * @phpstan-type ManagedAgentsBedrockAgentShape = array{
 *   id: string,
 *   archivedAt: \DateTimeInterface|null,
 *   createdAt: \DateTimeInterface,
 *   createdBy: ManagedAgentsCallerIdentityShape|null,
 *   description: string|null,
 *   mcpServers: list<ManagedAgentsAWSAgentCoreGatewayMCPServer|ManagedAgentsAWSAgentCoreGatewayMCPServerShape>,
 *   metadata: array<string,string>,
 *   model: BetaManagedAgentsModelConfig|BetaManagedAgentsModelConfigShape,
 *   multiagent: null|ManagedAgentsBedrockMultiagentCoordinator|ManagedAgentsBedrockMultiagentCoordinatorShape,
 *   name: string,
 *   resourceARN: string|null,
 *   skills: list<ManagedAgentsSandboxSkillShape>,
 *   system: string|null,
 *   tools: list<ManagedAgentsBedrockAgentToolShape>,
 *   type: 'agent',
 *   updatedAt: \DateTimeInterface,
 *   version: int,
 *   executionIdentity?: null|BetaManagedAgentsAWSRoleExecutionIdentity|BetaManagedAgentsAWSRoleExecutionIdentityShape,
 * }
 */
final class ManagedAgentsBedrockAgent implements BaseModel
{
    /** @use SdkModel<ManagedAgentsBedrockAgentShape> */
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
     * When the agent was archived. Null if not archived.
     */
    #[Required('archived_at')]
    public ?\DateTimeInterface $archivedAt;

    /**
     * When version 1 was created. The same on every version.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * The caller that created the agent. The same on every version. Null when no creator was recorded.
     *
     * @var ManagedAgentsCallerIdentityVariants|null $createdBy
     */
    #[Required('created_by', union: ManagedAgentsCallerIdentity::class)]
    public ManagedAgentsPersonActor|ManagedAgentsRoleActor|null $createdBy;

    /**
     * Description of what the agent does. Null until set.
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
     * Arbitrary key-value metadata.
     *
     * @var array<string,string> $metadata
     */
    #[Required(map: 'string')]
    public array $metadata;

    /**
     * Model the agent uses.
     */
    #[Required]
    public BetaManagedAgentsModelConfig $model;

    /**
     * Multiagent orchestration configuration. Null when the agent is single-threaded.
     */
    #[Required]
    public ?ManagedAgentsBedrockMultiagentCoordinator $multiagent;

    /**
     * Human-readable name of the agent.
     */
    #[Required]
    public string $name;

    /**
     * ARN of the agent itself, not of an IAM role. It never changes. Null for an agent that was created without one.
     */
    #[Required('resource_arn')]
    public ?string $resourceARN;

    /**
     * Folders of skills available to the agent.
     *
     * @var list<ManagedAgentsSandboxSkillVariants> $skills
     */
    #[Required(list: ManagedAgentsSandboxSkill::class)]
    public array $skills;

    /**
     * System prompt. Null until set.
     */
    #[Required]
    public ?string $system;

    /**
     * Tool configurations available to the agent, with every default filled in.
     *
     * @var list<ManagedAgentsBedrockAgentToolVariants> $tools
     */
    #[Required(list: ManagedAgentsBedrockAgentTool::class)]
    public array $tools;

    /**
     * When this version was written.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * The agent's current version. Starts at 1 and increments when an update changes the agent.
     */
    #[Required]
    public int $version;

    /**
     * The IAM role that a session of this agent can take when its create-session request names no role (see the text of `execution_identity` on create session), as an object: `{"type": "aws_role", "role_arn": "<role ARN>"}`. It is set when the agent is created and never changes, so every version returns the same value. A different role needs a new agent. This field does not limit the roles of the agent's sessions: a create-session request can name another role. It is not the execution role of the session's sandbox. This field is null only for an agent that was stored with no role, which no request can create.
     */
    #[Optional('execution_identity', nullable: true)]
    public ?BetaManagedAgentsAWSRoleExecutionIdentity $executionIdentity;

    /**
     * `new ManagedAgentsBedrockAgent()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsBedrockAgent::with(
     *   id: ...,
     *   archivedAt: ...,
     *   createdAt: ...,
     *   createdBy: ...,
     *   description: ...,
     *   mcpServers: ...,
     *   metadata: ...,
     *   model: ...,
     *   multiagent: ...,
     *   name: ...,
     *   resourceARN: ...,
     *   skills: ...,
     *   system: ...,
     *   tools: ...,
     *   updatedAt: ...,
     *   version: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsBedrockAgent())
     *   ->withID(...)
     *   ->withArchivedAt(...)
     *   ->withCreatedAt(...)
     *   ->withCreatedBy(...)
     *   ->withDescription(...)
     *   ->withMCPServers(...)
     *   ->withMetadata(...)
     *   ->withModel(...)
     *   ->withMultiagent(...)
     *   ->withName(...)
     *   ->withResourceARN(...)
     *   ->withSkills(...)
     *   ->withSystem(...)
     *   ->withTools(...)
     *   ->withUpdatedAt(...)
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
     * @param ManagedAgentsCallerIdentityShape|null $createdBy
     * @param list<ManagedAgentsAWSAgentCoreGatewayMCPServer|ManagedAgentsAWSAgentCoreGatewayMCPServerShape> $mcpServers
     * @param array<string,string> $metadata
     * @param BetaManagedAgentsModelConfig|BetaManagedAgentsModelConfigShape $model
     * @param ManagedAgentsBedrockMultiagentCoordinator|ManagedAgentsBedrockMultiagentCoordinatorShape|null $multiagent
     * @param list<ManagedAgentsSandboxSkillShape> $skills
     * @param list<ManagedAgentsBedrockAgentToolShape> $tools
     * @param BetaManagedAgentsAWSRoleExecutionIdentity|BetaManagedAgentsAWSRoleExecutionIdentityShape|null $executionIdentity
     */
    public static function with(
        string $id,
        ?\DateTimeInterface $archivedAt,
        \DateTimeInterface $createdAt,
        ManagedAgentsPersonActor|array|ManagedAgentsRoleActor|null $createdBy,
        ?string $description,
        array $mcpServers,
        array $metadata,
        BetaManagedAgentsModelConfig|array $model,
        ManagedAgentsBedrockMultiagentCoordinator|array|null $multiagent,
        string $name,
        ?string $resourceARN,
        array $skills,
        ?string $system,
        array $tools,
        \DateTimeInterface $updatedAt,
        int $version,
        BetaManagedAgentsAWSRoleExecutionIdentity|array|null $executionIdentity = null,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['archivedAt'] = $archivedAt;
        $self['createdAt'] = $createdAt;
        $self['createdBy'] = $createdBy;
        $self['description'] = $description;
        $self['mcpServers'] = $mcpServers;
        $self['metadata'] = $metadata;
        $self['model'] = $model;
        $self['multiagent'] = $multiagent;
        $self['name'] = $name;
        $self['resourceARN'] = $resourceARN;
        $self['skills'] = $skills;
        $self['system'] = $system;
        $self['tools'] = $tools;
        $self['updatedAt'] = $updatedAt;
        $self['version'] = $version;

        null !== $executionIdentity && $self['executionIdentity'] = $executionIdentity;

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
     * When the agent was archived. Null if not archived.
     */
    public function withArchivedAt(?\DateTimeInterface $archivedAt): self
    {
        $self = clone $this;
        $self['archivedAt'] = $archivedAt;

        return $self;
    }

    /**
     * When version 1 was created. The same on every version.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * The caller that created the agent. The same on every version. Null when no creator was recorded.
     *
     * @param ManagedAgentsCallerIdentityShape|null $createdBy
     */
    public function withCreatedBy(
        ManagedAgentsPersonActor|array|ManagedAgentsRoleActor|null $createdBy
    ): self {
        $self = clone $this;
        $self['createdBy'] = $createdBy;

        return $self;
    }

    /**
     * Description of what the agent does. Null until set.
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
     * Arbitrary key-value metadata.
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
     * Multiagent orchestration configuration. Null when the agent is single-threaded.
     *
     * @param ManagedAgentsBedrockMultiagentCoordinator|ManagedAgentsBedrockMultiagentCoordinatorShape|null $multiagent
     */
    public function withMultiagent(
        ManagedAgentsBedrockMultiagentCoordinator|array|null $multiagent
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
     * ARN of the agent itself, not of an IAM role. It never changes. Null for an agent that was created without one.
     */
    public function withResourceARN(?string $resourceARN): self
    {
        $self = clone $this;
        $self['resourceARN'] = $resourceARN;

        return $self;
    }

    /**
     * Folders of skills available to the agent.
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
     * System prompt. Null until set.
     */
    public function withSystem(?string $system): self
    {
        $self = clone $this;
        $self['system'] = $system;

        return $self;
    }

    /**
     * Tool configurations available to the agent, with every default filled in.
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
     * When this version was written.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * The agent's current version. Starts at 1 and increments when an update changes the agent.
     */
    public function withVersion(int $version): self
    {
        $self = clone $this;
        $self['version'] = $version;

        return $self;
    }

    /**
     * The IAM role that a session of this agent can take when its create-session request names no role (see the text of `execution_identity` on create session), as an object: `{"type": "aws_role", "role_arn": "<role ARN>"}`. It is set when the agent is created and never changes, so every version returns the same value. A different role needs a new agent. This field does not limit the roles of the agent's sessions: a create-session request can name another role. It is not the execution role of the session's sandbox. This field is null only for an agent that was stored with no role, which no request can create.
     *
     * @param BetaManagedAgentsAWSRoleExecutionIdentity|BetaManagedAgentsAWSRoleExecutionIdentityShape|null $executionIdentity
     */
    public function withExecutionIdentity(
        BetaManagedAgentsAWSRoleExecutionIdentity|array|null $executionIdentity
    ): self {
        $self = clone $this;
        $self['executionIdentity'] = $executionIdentity;

        return $self;
    }
}
