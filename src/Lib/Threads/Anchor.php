<?php

declare(strict_types=1);

namespace Anthropic\Lib\Threads;

/**
 * The thread on the API that the next turn continues.
 *
 * @internal
 */
final class Anchor
{
    /**
     * @param array{system: string, tools: string} $createdWith the `system` and `tools` that the thread was created with, as JSON
     * @param string|null $replayedWith The request fields, as JSON, of the turn that created the thread because the API did not find the one before it. `null` when the thread replaced none, or when a turn has continued it.
     */
    public function __construct(
        public readonly string $previousMessageId,
        public readonly array $createdWith,
        public readonly ?string $replayedWith,
    ) {}
}
