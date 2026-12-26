<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsS3MountErrorObject\RetryStatus;
use Anthropic\Beta\Sessions\Events\ManagedAgentsRetryStatusExhausted;
use Anthropic\Beta\Sessions\Events\ManagedAgentsRetryStatusRetrying;
use Anthropic\Beta\Sessions\Events\ManagedAgentsRetryStatusTerminal;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A mount failed, and no more specific error type describes the cause. It can also be sent, with a null `path`, when the sandbox is not ready in time. No tool runs in the sandbox until it starts successfully.
 *
 * @phpstan-import-type RetryStatusShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsS3MountErrorObject\RetryStatus
 * @phpstan-import-type RetryStatusVariants from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsS3MountErrorObject\RetryStatus
 *
 * @phpstan-type BetaManagedAgentsS3MountErrorObjectShape = array{
 *   message: string,
 *   path: string|null,
 *   retryStatus: RetryStatusShape,
 *   type: 's3_mount_error',
 * }
 */
final class BetaManagedAgentsS3MountErrorObject implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsS3MountErrorObjectShape> */
    use SdkModel;

    /** @var 's3_mount_error' $type */
    #[Required(type: new ConstantOf('s3_mount_error'))]
    public string $type = 's3_mount_error';

    /**
     * Human-readable error description.
     */
    #[Required]
    public string $message;

    /**
     * The `mount_path` of the entry that failed. Null when it could not be identified.
     */
    #[Required]
    public ?string $path;

    /**
     * What the client should do next. Always `exhausted`. Fix the cause, if there is one, before trying again. This error can end a running turn with the stop reason `retries_exhausted`. To retry, send a new message, which tries the mounts and copies again. Messages the session already accepted are kept, so do not send them again. If the session is already idle, it keeps its stop reason, and no `session.status_idle` event follows. If the sandbox stopped while a tool call was running and the retry fails too, create a new session.
     *
     * @var RetryStatusVariants $retryStatus
     */
    #[Required('retry_status', union: RetryStatus::class)]
    public ManagedAgentsRetryStatusRetrying|ManagedAgentsRetryStatusExhausted|ManagedAgentsRetryStatusTerminal $retryStatus;

    /**
     * `new BetaManagedAgentsS3MountErrorObject()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaManagedAgentsS3MountErrorObject::with(
     *   message: ...,
     *   path: ...,
     *   retryStatus: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaManagedAgentsS3MountErrorObject())
     *   ->withMessage(...)
     *   ->withPath(...)
     *   ->withRetryStatus(...)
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
     * @param RetryStatusShape $retryStatus
     */
    public static function with(
        string $message,
        ?string $path,
        ManagedAgentsRetryStatusRetrying|array|ManagedAgentsRetryStatusExhausted|ManagedAgentsRetryStatusTerminal $retryStatus,
    ): self {
        $self = new self;

        $self['message'] = $message;
        $self['path'] = $path;
        $self['retryStatus'] = $retryStatus;

        return $self;
    }

    /**
     * Human-readable error description.
     */
    public function withMessage(string $message): self
    {
        $self = clone $this;
        $self['message'] = $message;

        return $self;
    }

    /**
     * The `mount_path` of the entry that failed. Null when it could not be identified.
     */
    public function withPath(?string $path): self
    {
        $self = clone $this;
        $self['path'] = $path;

        return $self;
    }

    /**
     * What the client should do next. Always `exhausted`. Fix the cause, if there is one, before trying again. This error can end a running turn with the stop reason `retries_exhausted`. To retry, send a new message, which tries the mounts and copies again. Messages the session already accepted are kept, so do not send them again. If the session is already idle, it keeps its stop reason, and no `session.status_idle` event follows. If the sandbox stopped while a tool call was running and the retry fails too, create a new session.
     *
     * @param RetryStatusShape $retryStatus
     */
    public function withRetryStatus(
        ManagedAgentsRetryStatusRetrying|array|ManagedAgentsRetryStatusExhausted|ManagedAgentsRetryStatusTerminal $retryStatus,
    ): self {
        $self = clone $this;
        $self['retryStatus'] = $retryStatus;

        return $self;
    }

    /**
     * @param 's3_mount_error' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
