<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureProcess;

/**
 * @template Word of string
 *
 * @internal
 */
final class RunResult
{
    /** @param Word $exit the caller's word for the exit code */
    public function __construct(public readonly string $exit, public readonly string $stdout) {}
}
