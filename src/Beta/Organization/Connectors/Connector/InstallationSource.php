<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors\Connector;

/**
 * `directory` when added from a directory listing, otherwise `custom`.
 */
enum InstallationSource: string
{
    case CUSTOM = 'custom';

    case DIRECTORY = 'directory';
}
