<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions;

enum ManagedAgentsBedrockDeltaType: string
{
    case AGENT_MESSAGE = 'agent.message';

    case AGENT_THINKING = 'agent.thinking';
}
