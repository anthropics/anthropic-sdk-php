<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors\RBACRoles\BetaConnectorRBACRole;

/**
 * `allow` (members need not approve each tool call), `ask` (members approve tool calls), `blocked` (the role does not grant the connector), `custom` (the role grants some of the connector's tools individually) or `unknown` (this endpoint did not read the role's grants, because the role holds more permissions than this endpoint reads or was no longer found when its grants were read; list them with the List RBAC Role Permissions endpoint).
 */
enum Permission: string
{
    case ALLOW = 'allow';

    case ASK = 'ask';

    case BLOCKED = 'blocked';

    case CUSTOM = 'custom';

    case UNKNOWN = 'unknown';
}
