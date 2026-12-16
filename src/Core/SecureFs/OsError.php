<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureFs;

/**
 * What the OS refused. Lookup::lookup turns it into a SecureFsException.
 *
 * @internal
 */
final class OsError extends \Exception
{
    /** Not from the OS: what was opened is not what the directory holds under that name. Only a swap does that. */
    public const SWAPPED = 'SWAPPED';

    public function __construct(public readonly string $errno)
    {
        parent::__construct($errno);
    }
}
