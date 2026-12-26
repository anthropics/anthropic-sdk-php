<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist\IPAllowlistEnforcement;

enum Type: string
{
    case ENABLED = 'enabled';

    case DISABLED = 'disabled';
}
