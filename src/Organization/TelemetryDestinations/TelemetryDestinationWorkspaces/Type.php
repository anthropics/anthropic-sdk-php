<?php

declare(strict_types=1);

namespace Anthropic\Organization\TelemetryDestinations\TelemetryDestinationWorkspaces;

enum Type: string
{
    case ALL = 'all';

    case INCLUDE = 'include';

    case EXCLUDE = 'exclude';
}
