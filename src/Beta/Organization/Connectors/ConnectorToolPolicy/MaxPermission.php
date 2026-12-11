<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors\ConnectorToolPolicy;

/**
 * The most a member may choose for the tool: `allow` (Claude calls it without asking), `ask` (the member approves each call) or `blocked` (the tool cannot be used).
 */
enum MaxPermission: string
{
    case ALLOW = 'allow';

    case ASK = 'ask';

    case BLOCKED = 'blocked';
}
