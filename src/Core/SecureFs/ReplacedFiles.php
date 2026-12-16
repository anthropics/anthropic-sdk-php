<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureFs;

/**
 * A replaced file keeps its mode, for a tree that people edit too, or becomes 0600. A new file is owner-only.
 *
 * @internal
 */
enum ReplacedFiles: string
{
    case KeepPermissions = 'keep-permissions';
    case OwnerOnly = 'owner-only';
}
