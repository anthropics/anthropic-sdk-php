<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureFs;

/**
 * @internal
 */
enum IfExists: string
{
    case Replace = 'replace';
    case Refuse = 'refuse';
}
