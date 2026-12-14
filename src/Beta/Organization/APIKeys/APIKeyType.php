<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\APIKeys;

/**
 * Type of an API key.
 */
enum APIKeyType: string
{
    case LEGACY_ADMIN = 'legacy_admin';

    case LEGACY_WORKSPACE = 'legacy_workspace';

    case SERVICE_ACCOUNT = 'service_account';

    case USER = 'user';
}
