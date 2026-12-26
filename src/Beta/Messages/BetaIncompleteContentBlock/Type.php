<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages\BetaIncompleteContentBlock;

enum Type: string
{
    case INCOMPLETE_TEXT = 'incomplete_text';

    case INCOMPLETE_THINKING = 'incomplete_thinking';

    case INCOMPLETE_TOOL_USE = 'incomplete_tool_use';

    case INCOMPLETE_SERVER_TOOL_USE = 'incomplete_server_tool_use';

    case INCOMPLETE_MCP_TOOL_USE = 'incomplete_mcp_tool_use';
}
