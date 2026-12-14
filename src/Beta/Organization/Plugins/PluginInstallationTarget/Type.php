<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Plugins\PluginInstallationTarget;

enum Type: string
{
    case ORGANIZATION = 'organization';

    case RBAC_GROUP = 'rbac_group';
}
