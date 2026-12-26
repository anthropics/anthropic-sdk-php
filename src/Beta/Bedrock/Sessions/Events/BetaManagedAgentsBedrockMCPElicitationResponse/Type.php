<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockMCPElicitationResponse;

enum Type: string
{
    case ACCEPT = 'accept';

    case DECLINE = 'decline';

    case CANCEL = 'cancel';
}
