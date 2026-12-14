<?php

declare(strict_types=1);

namespace Anthropic\Organization\Plugins;

enum PluginOwnerType: string
{
    case ORGANIZATION = 'organization';

    case USER = 'user';
}
