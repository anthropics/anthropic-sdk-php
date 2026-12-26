<?php

declare(strict_types=1);

namespace Anthropic\Organization\Plugins\PluginOwner;

enum Type: string
{
    case ORGANIZATION = 'organization';

    case USER = 'user';
}
