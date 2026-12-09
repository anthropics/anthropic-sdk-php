<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors\ConnectorListParams;

/**
 * Only connectors added this way: `directory` or `custom`.
 */
enum InstallationSource: string
{
    case CUSTOM = 'custom';

    case DIRECTORY = 'directory';
}
