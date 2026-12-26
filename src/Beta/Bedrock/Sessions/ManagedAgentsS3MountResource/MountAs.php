<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\ManagedAgentsS3MountResource;

/**
 * The mode the folder is mounted in each time the sandbox starts, as set when the session was created. It does not report the folder's current mode.
 */
enum MountAs: string
{
    case READ_WRITE = 'read_write';

    case READ_ONLY = 'read_only';
}
