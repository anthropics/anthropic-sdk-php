<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureProcess;

/**
 * The cap counts for each stream. If one has more, both are heads.
 *
 * @internal
 */
final class TruncatedExchange
{
    /** @param string $rest what follows the marker on its line of stdout */
    public function __construct(
        public readonly string $stdoutHead,
        public readonly string $stderrHead,
        public readonly string $rest,
    ) {}
}
