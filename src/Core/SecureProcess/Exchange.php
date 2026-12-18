<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureProcess;

/**
 * @internal
 */
final class Exchange
{
    /** @param string $rest what follows the marker on its line of stdout */
    public function __construct(
        public readonly string $stdout,
        public readonly string $stderr,
        public readonly string $rest,
    ) {}
}
