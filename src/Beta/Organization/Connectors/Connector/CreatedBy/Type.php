<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors\Connector\CreatedBy;

enum Type: string
{
    case USER_ACTOR = 'user_actor';

    case API_ACTOR = 'api_actor';

    case SYSTEM_ACTOR = 'system_actor';
}
