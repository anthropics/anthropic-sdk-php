<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureFs;

/**
 * Everywhere else: names resolve against a path whose components were each looked at.
 *
 * @internal
 */
final class PlainDir extends Dir
{
    public function __construct(private readonly string $path) {}

    public function self(): string
    {
        return $this->path;
    }

    public function close(): void {}

    protected function child(string $name): Dir
    {
        return new self($this->at($name));
    }
}
