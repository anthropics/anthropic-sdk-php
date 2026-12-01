<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentToolParams;

enum Type: string
{
    case AGENT_TOOLSET_20260401 = 'agent_toolset_20260401';

    case MCP_TOOLSET = 'mcp_toolset';

    case CUSTOM = 'custom';

    case MEMORY_TOOLSET_20261030 = 'memory_toolset_20261030';
}
