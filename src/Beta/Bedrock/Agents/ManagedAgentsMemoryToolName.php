<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

/**
 * Memory tool identifier. `memory_list`, `memory_read` and `memory_search` read. `memory_write`, `memory_str_replace`, `memory_append` and `memory_delete` write.
 */
enum ManagedAgentsMemoryToolName: string
{
    case MEMORY_LIST = 'memory_list';

    case MEMORY_READ = 'memory_read';

    case MEMORY_SEARCH = 'memory_search';

    case MEMORY_WRITE = 'memory_write';

    case MEMORY_STR_REPLACE = 'memory_str_replace';

    case MEMORY_APPEND = 'memory_append';

    case MEMORY_DELETE = 'memory_delete';
}
