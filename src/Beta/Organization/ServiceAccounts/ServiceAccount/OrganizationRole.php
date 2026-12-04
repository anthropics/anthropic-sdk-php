<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ServiceAccounts\ServiceAccount;

/**
 * Org-level role. A token with `org:admin` scope can do only what the service account's roles allow. Rules granting `org:admin` are managed in the Console.
 */
enum OrganizationRole: string
{
    case ADMIN = 'admin';

    case DEVELOPER = 'developer';
}
