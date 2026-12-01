<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockEventParams;

enum Type: string
{
    case USER_MESSAGE = 'user.message';

    case USER_INTERRUPT = 'user.interrupt';

    case USER_TOOL_CONFIRMATION = 'user.tool_confirmation';

    case USER_CUSTOM_TOOL_RESULT = 'user.custom_tool_result';

    case SYSTEM_MESSAGE = 'system.message';

    case USER_MCP_ELICITATION_RESPONSE = 'user.mcp_elicitation_response';
}
