<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureFs;

/**
 * What walk hands its visitor.
 *
 * @internal
 */
final class Entry
{
    public function __construct(
        public readonly string $path,
        public readonly Kind $kind,
        public readonly int $size,
        public readonly int $mtimeNs,
        public readonly int $ctimeNs,
        public readonly bool $executable,
    ) {}
}
