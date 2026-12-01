<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockSessionErrorEvent;

use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsMountPathConflictErrorObject;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsS3AccessDeniedErrorObject;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsS3CopyErrorObject;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsS3MountErrorObject;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsS3NotFoundErrorObject;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsWorkingDirectoryErrorObject;
use Anthropic\Beta\Sessions\Events\ManagedAgentsCompactionLimitReachedErrorObject;
use Anthropic\Beta\Sessions\Events\ManagedAgentsMCPAuthenticationFailedErrorObject;
use Anthropic\Beta\Sessions\Events\ManagedAgentsMCPConnectionFailedErrorObject;
use Anthropic\Beta\Sessions\Events\ManagedAgentsModelOverloadedErrorObject;
use Anthropic\Beta\Sessions\Events\ManagedAgentsModelRateLimitedErrorObject;
use Anthropic\Beta\Sessions\Events\ManagedAgentsModelRequestFailedErrorObject;
use Anthropic\Beta\Sessions\Events\ManagedAgentsToolUseLimitReachedErrorObject;
use Anthropic\Beta\Sessions\Events\ManagedAgentsUnknownErrorObject;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-import-type ManagedAgentsUnknownErrorObjectShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsUnknownErrorObject
 * @phpstan-import-type ManagedAgentsModelOverloadedErrorObjectShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsModelOverloadedErrorObject
 * @phpstan-import-type ManagedAgentsModelRateLimitedErrorObjectShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsModelRateLimitedErrorObject
 * @phpstan-import-type ManagedAgentsModelRequestFailedErrorObjectShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsModelRequestFailedErrorObject
 * @phpstan-import-type ManagedAgentsMCPConnectionFailedErrorObjectShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsMCPConnectionFailedErrorObject
 * @phpstan-import-type ManagedAgentsMCPAuthenticationFailedErrorObjectShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsMCPAuthenticationFailedErrorObject
 * @phpstan-import-type ManagedAgentsToolUseLimitReachedErrorObjectShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsToolUseLimitReachedErrorObject
 * @phpstan-import-type ManagedAgentsCompactionLimitReachedErrorObjectShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsCompactionLimitReachedErrorObject
 * @phpstan-import-type BetaManagedAgentsS3AccessDeniedErrorObjectShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsS3AccessDeniedErrorObject
 * @phpstan-import-type BetaManagedAgentsS3NotFoundErrorObjectShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsS3NotFoundErrorObject
 * @phpstan-import-type BetaManagedAgentsS3MountErrorObjectShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsS3MountErrorObject
 * @phpstan-import-type BetaManagedAgentsS3CopyErrorObjectShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsS3CopyErrorObject
 * @phpstan-import-type BetaManagedAgentsMountPathConflictErrorObjectShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsMountPathConflictErrorObject
 * @phpstan-import-type BetaManagedAgentsWorkingDirectoryErrorObjectShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsWorkingDirectoryErrorObject
 *
 * @phpstan-type ErrorVariants = ManagedAgentsUnknownErrorObject|ManagedAgentsModelOverloadedErrorObject|ManagedAgentsModelRateLimitedErrorObject|ManagedAgentsModelRequestFailedErrorObject|ManagedAgentsMCPConnectionFailedErrorObject|ManagedAgentsMCPAuthenticationFailedErrorObject|ManagedAgentsToolUseLimitReachedErrorObject|ManagedAgentsCompactionLimitReachedErrorObject|BetaManagedAgentsS3AccessDeniedErrorObject|BetaManagedAgentsS3NotFoundErrorObject|BetaManagedAgentsS3MountErrorObject|BetaManagedAgentsS3CopyErrorObject|BetaManagedAgentsMountPathConflictErrorObject|BetaManagedAgentsWorkingDirectoryErrorObject
 * @phpstan-type ErrorShape = ErrorVariants|ManagedAgentsUnknownErrorObjectShape|ManagedAgentsModelOverloadedErrorObjectShape|ManagedAgentsModelRateLimitedErrorObjectShape|ManagedAgentsModelRequestFailedErrorObjectShape|ManagedAgentsMCPConnectionFailedErrorObjectShape|ManagedAgentsMCPAuthenticationFailedErrorObjectShape|ManagedAgentsToolUseLimitReachedErrorObjectShape|ManagedAgentsCompactionLimitReachedErrorObjectShape|BetaManagedAgentsS3AccessDeniedErrorObjectShape|BetaManagedAgentsS3NotFoundErrorObjectShape|BetaManagedAgentsS3MountErrorObjectShape|BetaManagedAgentsS3CopyErrorObjectShape|BetaManagedAgentsMountPathConflictErrorObjectShape|BetaManagedAgentsWorkingDirectoryErrorObjectShape
 */
final class Error implements ConverterSource
{
    use SdkUnion;

    public static function discriminator(): string
    {
        return 'type';
    }

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [
            'unknown_error' => ManagedAgentsUnknownErrorObject::class,
            'model_overloaded_error' => ManagedAgentsModelOverloadedErrorObject::class,
            'model_rate_limited_error' => ManagedAgentsModelRateLimitedErrorObject::class,
            'model_request_failed_error' => ManagedAgentsModelRequestFailedErrorObject::class,
            'mcp_connection_failed_error' => ManagedAgentsMCPConnectionFailedErrorObject::class,
            'mcp_authentication_failed_error' => ManagedAgentsMCPAuthenticationFailedErrorObject::class,
            'tool_use_limit_reached_error' => ManagedAgentsToolUseLimitReachedErrorObject::class,
            'compaction_limit_reached_error' => ManagedAgentsCompactionLimitReachedErrorObject::class,
            's3_access_denied_error' => BetaManagedAgentsS3AccessDeniedErrorObject::class,
            's3_not_found_error' => BetaManagedAgentsS3NotFoundErrorObject::class,
            's3_mount_error' => BetaManagedAgentsS3MountErrorObject::class,
            's3_copy_error' => BetaManagedAgentsS3CopyErrorObject::class,
            'mount_path_conflict_error' => BetaManagedAgentsMountPathConflictErrorObject::class,
            'working_directory_error' => BetaManagedAgentsWorkingDirectoryErrorObject::class,
        ];
    }
}
