<?php

declare(strict_types=1);

namespace Anthropic\Beta\UserProfiles\BetaUserProfilePolicyAttestationParams;

enum Type: string
{
    case LIST = 'list';

    case POLICY = 'policy';
}
