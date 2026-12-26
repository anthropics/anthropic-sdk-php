<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockSessionErrorEvent\Error;

enum Type: string
{
    case UNKNOWN_ERROR = 'unknown_error';

    case MODEL_OVERLOADED_ERROR = 'model_overloaded_error';

    case MODEL_RATE_LIMITED_ERROR = 'model_rate_limited_error';

    case MODEL_REQUEST_FAILED_ERROR = 'model_request_failed_error';

    case MCP_CONNECTION_FAILED_ERROR = 'mcp_connection_failed_error';

    case MCP_AUTHENTICATION_FAILED_ERROR = 'mcp_authentication_failed_error';

    case TOOL_USE_LIMIT_REACHED_ERROR = 'tool_use_limit_reached_error';

    case COMPACTION_LIMIT_REACHED_ERROR = 'compaction_limit_reached_error';

    case S3_ACCESS_DENIED_ERROR = 's3_access_denied_error';

    case S3_NOT_FOUND_ERROR = 's3_not_found_error';

    case S3_MOUNT_ERROR = 's3_mount_error';

    case S3_COPY_ERROR = 's3_copy_error';

    case MOUNT_PATH_CONFLICT_ERROR = 'mount_path_conflict_error';

    case WORKING_DIRECTORY_ERROR = 'working_directory_error';
}
