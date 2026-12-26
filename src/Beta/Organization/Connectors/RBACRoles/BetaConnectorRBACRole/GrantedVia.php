<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors\RBACRoles\BetaConnectorRBACRole;

/**
 * null when `permission` is `blocked` or `unknown`; otherwise `connector` when a tool-access grant of the role is on this connector or one of its tools, and `all_connectors` when only the role's grant on all connectors grants it. It says where a grant exists, not which grant set the level.
 */
enum GrantedVia: string
{
    case ALL_CONNECTORS = 'all_connectors';

    case CONNECTOR = 'connector';
}
