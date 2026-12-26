<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureFs;

/**
 * What stat returns. kind is never Link.
 *
 * @internal
 */
final class Stat
{
    /** PHP's stat has whole seconds only, so the last nine digits of both times are zeros. */
    public function __construct(
        public readonly Kind $kind,
        public readonly int $size,
        public readonly int $mtimeNs,
        public readonly int $ctimeNs,
        public readonly bool $executable,
    ) {}
}
