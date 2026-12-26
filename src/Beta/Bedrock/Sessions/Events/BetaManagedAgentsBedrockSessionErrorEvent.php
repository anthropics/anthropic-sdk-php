<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockSessionErrorEvent\Error;
use Anthropic\Beta\Sessions\Events\ManagedAgentsCompactionLimitReachedErrorObject;
use Anthropic\Beta\Sessions\Events\ManagedAgentsMCPAuthenticationFailedErrorObject;
use Anthropic\Beta\Sessions\Events\ManagedAgentsMCPConnectionFailedErrorObject;
use Anthropic\Beta\Sessions\Events\ManagedAgentsModelOverloadedErrorObject;
use Anthropic\Beta\Sessions\Events\ManagedAgentsModelRateLimitedErrorObject;
use Anthropic\Beta\Sessions\Events\ManagedAgentsModelRequestFailedErrorObject;
use Anthropic\Beta\Sessions\Events\ManagedAgentsToolUseLimitReachedErrorObject;
use Anthropic\Beta\Sessions\Events\ManagedAgentsUnknownErrorObject;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * An error event indicating a problem occurred during session execution.
 *
 * @phpstan-import-type ErrorShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockSessionErrorEvent\Error
 * @phpstan-import-type ErrorVariants from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockSessionErrorEvent\Error
 *
 * @phpstan-type BetaManagedAgentsBedrockSessionErrorEventShape = array{
 *   id: string,
 *   error: ErrorShape,
 *   processedAt: \DateTimeInterface,
 *   type: 'session.error',
 * }
 */
final class BetaManagedAgentsBedrockSessionErrorEvent implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsBedrockSessionErrorEventShape> */
    use SdkModel;

    /** @var 'session.error' $type */
    #[Required(type: new ConstantOf('session.error'))]
    public string $type = 'session.error';

    /**
     * Unique identifier for this event.
     */
    #[Required]
    public string $id;

    /** @var ErrorVariants $error */
    #[Required(union: Error::class)]
    public ManagedAgentsUnknownErrorObject|ManagedAgentsModelOverloadedErrorObject|ManagedAgentsModelRateLimitedErrorObject|ManagedAgentsModelRequestFailedErrorObject|ManagedAgentsMCPConnectionFailedErrorObject|ManagedAgentsMCPAuthenticationFailedErrorObject|ManagedAgentsToolUseLimitReachedErrorObject|ManagedAgentsCompactionLimitReachedErrorObject|BetaManagedAgentsS3AccessDeniedErrorObject|BetaManagedAgentsS3NotFoundErrorObject|BetaManagedAgentsS3MountErrorObject|BetaManagedAgentsS3CopyErrorObject|BetaManagedAgentsMountPathConflictErrorObject|BetaManagedAgentsWorkingDirectoryErrorObject $error;

    /**
     * Timestamp when the error occurred.
     */
    #[Required('processed_at')]
    public \DateTimeInterface $processedAt;

    /**
     * `new BetaManagedAgentsBedrockSessionErrorEvent()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaManagedAgentsBedrockSessionErrorEvent::with(
     *   id: ...,
     *   error: ...,
     *   processedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaManagedAgentsBedrockSessionErrorEvent())
     *   ->withID(...)
     *   ->withError(...)
     *   ->withProcessedAt(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param ErrorShape $error
     */
    public static function with(
        string $id,
        ManagedAgentsUnknownErrorObject|array|ManagedAgentsModelOverloadedErrorObject|ManagedAgentsModelRateLimitedErrorObject|ManagedAgentsModelRequestFailedErrorObject|ManagedAgentsMCPConnectionFailedErrorObject|ManagedAgentsMCPAuthenticationFailedErrorObject|ManagedAgentsToolUseLimitReachedErrorObject|ManagedAgentsCompactionLimitReachedErrorObject|BetaManagedAgentsS3AccessDeniedErrorObject|BetaManagedAgentsS3NotFoundErrorObject|BetaManagedAgentsS3MountErrorObject|BetaManagedAgentsS3CopyErrorObject|BetaManagedAgentsMountPathConflictErrorObject|BetaManagedAgentsWorkingDirectoryErrorObject $error,
        \DateTimeInterface $processedAt,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['error'] = $error;
        $self['processedAt'] = $processedAt;

        return $self;
    }

    /**
     * Unique identifier for this event.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * @param ErrorShape $error
     */
    public function withError(
        ManagedAgentsUnknownErrorObject|array|ManagedAgentsModelOverloadedErrorObject|ManagedAgentsModelRateLimitedErrorObject|ManagedAgentsModelRequestFailedErrorObject|ManagedAgentsMCPConnectionFailedErrorObject|ManagedAgentsMCPAuthenticationFailedErrorObject|ManagedAgentsToolUseLimitReachedErrorObject|ManagedAgentsCompactionLimitReachedErrorObject|BetaManagedAgentsS3AccessDeniedErrorObject|BetaManagedAgentsS3NotFoundErrorObject|BetaManagedAgentsS3MountErrorObject|BetaManagedAgentsS3CopyErrorObject|BetaManagedAgentsMountPathConflictErrorObject|BetaManagedAgentsWorkingDirectoryErrorObject $error,
    ): self {
        $self = clone $this;
        $self['error'] = $error;

        return $self;
    }

    /**
     * Timestamp when the error occurred.
     */
    public function withProcessedAt(\DateTimeInterface $processedAt): self
    {
        $self = clone $this;
        $self['processedAt'] = $processedAt;

        return $self;
    }

    /**
     * @param 'session.error' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
