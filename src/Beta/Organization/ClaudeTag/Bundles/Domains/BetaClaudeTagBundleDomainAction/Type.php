<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\BetaClaudeTagBundleDomainAction;

enum Type: string
{
    case ALLOW = 'allow';

    case BLOCK = 'block';
}
