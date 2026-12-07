<?php

declare(strict_types=1);

namespace Anthropic\Beta\UserProfiles\BetaUserProfileEnforcementAction;

enum Type: string
{
    case RESTRICTION = 'restriction';

    case BAN = 'ban';
}
