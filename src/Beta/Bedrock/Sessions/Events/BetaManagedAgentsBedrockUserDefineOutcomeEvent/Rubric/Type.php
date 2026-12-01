<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserDefineOutcomeEvent\Rubric;

enum Type: string
{
    case FILE = 'file';

    case TEXT = 'text';
}
