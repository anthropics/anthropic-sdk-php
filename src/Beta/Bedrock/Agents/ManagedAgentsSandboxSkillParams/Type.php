<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents\ManagedAgentsSandboxSkillParams;

enum Type: string
{
    case SANDBOX_PATH = 'sandbox_path';

    case S3_MOUNT = 's3_mount';
}
