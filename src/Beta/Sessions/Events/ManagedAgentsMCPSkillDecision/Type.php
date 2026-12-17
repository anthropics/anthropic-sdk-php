<?php

declare(strict_types=1);

namespace Anthropic\Beta\Sessions\Events\ManagedAgentsMCPSkillDecision;

enum Type: string
{
    case ALLOW = 'allow';

    case DENY = 'deny';
}
