<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureFs;

/**
 * @internal
 */
enum Kind: string
{
    case File = 'file';
    case Dir = 'dir';
    case Link = 'link';
    case Other = 'other';
}
