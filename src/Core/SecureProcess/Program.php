<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureProcess;

/**
 * A program file to run. Only Programs makes one.
 *
 * @internal
 */
final class Program
{
    /**
     * @param string $file what the kernel gets, and what the program is told its name is
     * @param string $name for messages
     */
    private function __construct(public readonly string $file, public readonly string $name) {}
}
