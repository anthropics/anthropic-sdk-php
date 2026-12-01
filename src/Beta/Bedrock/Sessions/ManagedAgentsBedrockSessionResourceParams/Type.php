<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionResourceParams;

enum Type: string
{
    case MEMORY_STORE = 'memory_store';

    case S3_MOUNT = 's3_mount';

    case S3_OBJECT = 's3_object';

    case SANDBOX_PATH = 'sandbox_path';
}
