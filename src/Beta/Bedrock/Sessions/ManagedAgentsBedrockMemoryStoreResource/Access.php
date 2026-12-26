<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockMemoryStoreResource;

/**
 * Access mode for the store. `read_write` if the request didn't set it.
 */
enum Access: string
{
    case READ_WRITE = 'read_write';

    case READ_ONLY = 'read_only';
}
