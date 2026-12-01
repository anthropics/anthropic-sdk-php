<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockDocumentSource;

enum Type: string
{
    case BASE64 = 'base64';

    case TEXT = 'text';
}
