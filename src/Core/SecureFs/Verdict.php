<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureFs;

/**
 * What a visitor can answer. Null goes on.
 *
 * @internal
 */
enum Verdict
{
    /** Stay out of this directory. */
    case Skip;
    case Stop;
}
