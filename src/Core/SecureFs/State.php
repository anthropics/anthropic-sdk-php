<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureFs;

/**
 * What a root is: a trusted directory, and the real names from there down to the root. Nothing is held open.
 *
 * @internal
 */
final class State
{
    /**
     * @param list<string> $floor
     * @param list<string> $readOnly
     */
    public function __construct(
        public readonly string $top,
        public readonly array $floor,
        public readonly bool $keepPermissions,
        public readonly array $readOnly,
    ) {}

    /** @param list<string> $floor */
    public function withFloor(array $floor, ?bool $keepPermissions = null): self
    {
        return new self($this->top, $floor, $keepPermissions ?? $this->keepPermissions, $this->readOnly);
    }
}
