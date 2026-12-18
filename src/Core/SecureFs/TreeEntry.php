<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureFs;

/**
 * One entry of writeTree.
 *
 * @internal
 */
final class TreeEntry
{
    private function __construct(
        public readonly string $path,
        public readonly Kind $kind,
        public readonly bool $executable,
        public readonly string $content,
    ) {}

    public static function dir(string $path): self
    {
        return new self($path, Kind::Dir, false, '');
    }

    public static function file(string $path, bool $executable, string $content): self
    {
        return new self($path, Kind::File, $executable, $content);
    }
}
