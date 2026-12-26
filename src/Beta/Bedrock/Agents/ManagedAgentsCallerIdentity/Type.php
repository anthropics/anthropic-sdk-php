<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity;

enum Type: string
{
    case PERSON_ACTOR = 'person_actor';

    case ROLE_ACTOR = 'role_actor';

    case IAM_USER_ACTOR = 'iam_user_actor';

    case ROOT_USER_ACTOR = 'root_user_actor';
}
