<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureFs;

/**
 * A write that is refused before it starts never touches the stream, so the caller closes it.
 *
 * @internal
 */
final class Stream
{
    /** @param iterable<string> $stream */
    public function __construct(public readonly iterable $stream, public readonly ?int $maxBytes) {}
}
