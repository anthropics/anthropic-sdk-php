<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions;

use Anthropic\Beta\Bedrock\Agents\ManagedAgentsAWSAgentCoreGatewayMCPServerParams;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentToolParams;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Mid-session agent configuration update. Only `tools` and `mcp_servers` are updatable. Full replacement: the provided array becomes the new value. To preserve existing entries, GET the session, modify the array, and POST it back.
 *
 * @phpstan-import-type ManagedAgentsAWSAgentCoreGatewayMCPServerParamsShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsAWSAgentCoreGatewayMCPServerParams
 * @phpstan-import-type ManagedAgentsBedrockAgentToolParamsShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentToolParams
 * @phpstan-import-type ManagedAgentsBedrockAgentToolParamsVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentToolParams
 *
 * @phpstan-type ManagedAgentsBedrockSessionAgentUpdateShape = array{
 *   mcpServers?: list<ManagedAgentsAWSAgentCoreGatewayMCPServerParams|ManagedAgentsAWSAgentCoreGatewayMCPServerParamsShape>|null,
 *   tools?: list<ManagedAgentsBedrockAgentToolParamsShape>|null,
 * }
 */
final class ManagedAgentsBedrockSessionAgentUpdate implements BaseModel
{
    /** @use SdkModel<ManagedAgentsBedrockSessionAgentUpdateShape> */
    use SdkModel;

    /**
     * Replacement MCP server list. Full replacement: the provided array becomes the new value. Send an empty array or null to clear; omit to preserve.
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
     * Replacement tool list. Full replacement: the provided array becomes the new value. Send an empty array or null to clear; omit to preserve. `web_fetch` and `web_search` are not supported on Amazon Bedrock: a `configs` entry that names either fails with a 400 error.
     *
     * @var list<ManagedAgentsBedrockAgentToolParamsVariants>|null $tools
     */
    #[Optional(
        list: ManagedAgentsBedrockAgentToolParams::class,
        nullable: true,
    )]
    public ?array $tools;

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
     * @param list<ManagedAgentsBedrockAgentToolParamsShape>|null $tools
     */
    public static function with(
        ?array $mcpServers = null,
        ?array $tools = null,
    ): self {
        $self = new self;

        null !== $mcpServers && $self['mcpServers'] = $mcpServers;
        null !== $tools && $self['tools'] = $tools;

        return $self;
    }

    /**
     * Replacement MCP server list. Full replacement: the provided array becomes the new value. Send an empty array or null to clear; omit to preserve.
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
     * Replacement tool list. Full replacement: the provided array becomes the new value. Send an empty array or null to clear; omit to preserve. `web_fetch` and `web_search` are not supported on Amazon Bedrock: a `configs` entry that names either fails with a 400 error.
     *
     * @param list<ManagedAgentsBedrockAgentToolParamsShape>|null $tools
     */
    public function withTools(?array $tools): self
    {
        $self = clone $this;
        $self['tools'] = $tools;

        return $self;
    }
}
