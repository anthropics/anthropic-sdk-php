<?php

declare(strict_types=1);

namespace Anthropic\Core\SecureFs;

/**
 * SkipNames passes over a name that cannot be handed back. Skip also passes over what the OS does not show.
 *
 * @internal
 */
enum IfUnlistable: string
{
    case Skip = 'skip';
    case SkipNames = 'skip-names';
    case Refuse = 'refuse';
}
