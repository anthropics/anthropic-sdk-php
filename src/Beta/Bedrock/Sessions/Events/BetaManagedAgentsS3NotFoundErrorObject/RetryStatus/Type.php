<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsS3NotFoundErrorObject\RetryStatus;

enum Type: string
{
    case RETRYING = 'retrying';

    case EXHAUSTED = 'exhausted';

    case TERMINAL = 'terminal';
}
