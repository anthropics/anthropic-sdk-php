<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureFs;

/**
 * Where something in a Root is on the host, for a process. Its name may come from anyone, so it is no TrustedPath.
 *
 * @internal
 */
final class SubprocessPath
{
    private function __construct(private readonly string $path) {}

    public function value(): string
    {
        return $this->path;
    }
}
