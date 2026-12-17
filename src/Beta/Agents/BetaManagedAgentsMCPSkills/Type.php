<?php

declare(strict_types=1);

namespace Anthropic\Beta\Agents\BetaManagedAgentsMCPSkills;

enum Type: string
{
    case ENABLED = 'enabled';

    case DISABLED = 'disabled';
}
