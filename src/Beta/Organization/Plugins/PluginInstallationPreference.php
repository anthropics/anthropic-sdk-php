<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Plugins;

enum PluginInstallationPreference: string
{
    case AUTO_INSTALL = 'auto_install';

    case AVAILABLE = 'available';

    case NOT_AVAILABLE = 'not_available';

    case REQUIRED = 'required';
}
