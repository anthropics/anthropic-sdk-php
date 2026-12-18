<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureProcess;

/**
 * A cut result has a head and no stdout, so that it cannot be read as a whole one.
 *
 * @internal
 */
final class Truncated
{
    public function __construct(public readonly string $head) {}
}
