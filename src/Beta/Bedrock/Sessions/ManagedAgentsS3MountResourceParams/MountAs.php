<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\ManagedAgentsS3MountResourceParams;

/**
 * The mode the folder is mounted in each time the sandbox starts. Required, so no folder starts writable unless you ask for it. In a `read_write` folder a tool can create, replace and delete files, but cannot append to or rename them. A save that appends, renames or changes a file in place fails and can leave the file empty, so a tool should build the file elsewhere and copy it in.
 *
 * This is only the starting mode. Code in the sandbox may be able to mount the folder again in the other mode, and can call S3 directly as the execution role of the sandbox that `environment_id` names. That role is not the one in `execution_identity`. To keep a folder read-only, give the sandbox's execution role no write access to it.
 *
 * In either mode, the sandbox's execution role must be able to list and read the folder. A folder that it can write but not read can mount while it is empty, and then fail at every start with `s3_access_denied_error` once it holds a file.
 */
enum MountAs: string
{
    case READ_WRITE = 'read_write';

    case READ_ONLY = 'read_only';
}
