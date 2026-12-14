<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\PluginMarketplaces;

enum PluginMarketplaceSource: string
{
    case DIRECTORY = 'directory';

    case GITHUB = 'github';

    case GITLAB = 'gitlab';

    case MANUAL = 'manual';

    case PUBLIC_GIT = 'public_git';
}
