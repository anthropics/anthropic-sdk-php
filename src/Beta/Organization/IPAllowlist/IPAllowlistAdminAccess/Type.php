<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist\IPAllowlistAdminAccess;

enum Type: string
{
    case ANY_ADDRESS = 'any_address';

    case LISTED_ADDRESSES_ONLY = 'listed_addresses_only';
}
