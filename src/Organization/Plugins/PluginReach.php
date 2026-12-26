<?php

declare(strict_types=1);

namespace Anthropic\Organization\Plugins;

enum PluginReach: string
{
    case CONTAINED = 'contained';

    case PRIVILEGED = 'privileged';

    case REMOTE = 'remote';
}
