<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureProcess;

/**
 * Keeps the first bytes and counts the rest as overflow.
 *
 * @internal
 */
final class Head
{
    public bool $overflowed = false;
    private string $bytes = '';

    public function __construct(private int $room) {}

    public function add(string $chunk): void
    {
        $this->overflowed = $this->overflowed || strlen($chunk) > $this->room;
        $this->bytes .= substr($chunk, 0, $this->room);
        $this->room -= min(strlen($chunk), $this->room);
    }

    public function text(): string
    {
        return SecureProcess::toText($this->bytes);
    }
}
