<?php

declare(strict_types=1);

namespace Anthropic\Beta\UserProfiles\BetaUserProfilePolicyAttestation;

enum Type: string
{
    case LIST = 'list';

    case POLICY = 'policy';

    case UNSPECIFIED = 'unspecified';
}
