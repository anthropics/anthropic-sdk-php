<?php

declare(strict_types=1);

namespace Anthropic\Beta\Agents\BetaManagedAgentsMCPSkillPermissionPolicy;

enum Type: string
{
    case ALWAYS_ALLOW = 'always_allow';

    case ASK_ONCE = 'ask_once';

    case AUTO = 'auto';
}
