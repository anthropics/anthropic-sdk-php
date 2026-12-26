<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains;

/**
 * An HTTP method.
 */
enum BetaClaudeTagBundleDomainMethod: string
{
    case GET = 'GET';

    case HEAD = 'HEAD';

    case POST = 'POST';

    case PUT = 'PUT';

    case PATCH = 'PATCH';

    case DELETE = 'DELETE';

    case OPTIONS = 'OPTIONS';
}
