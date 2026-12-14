<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Plugins;

enum PluginOwnerType: string
{
    case ORGANIZATION = 'organization';

    case USER = 'user';
}
