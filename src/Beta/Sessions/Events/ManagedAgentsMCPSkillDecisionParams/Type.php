<?php

declare(strict_types=1);

namespace Anthropic\Beta\Sessions\Events\ManagedAgentsMCPSkillDecisionParams;

enum Type: string
{
    case ALLOW = 'allow';

    case DENY = 'deny';
}
