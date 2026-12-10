<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsMountPathConflictErrorObject\RetryStatus;
use Anthropic\Beta\Sessions\Events\ManagedAgentsRetryStatusExhausted;
use Anthropic\Beta\Sessions\Events\ManagedAgentsRetryStatusRetrying;
use Anthropic\Beta\Sessions\Events\ManagedAgentsRetryStatusTerminal;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The `mount_path` of an `s3_mount` or `s3_object` is at, above, or under a mount the sandbox already holds. An `s3_object` under storage kept for this session alone, such as AgentCore session storage, is not a conflict. A retry cannot clear the conflict: create a new session with another path, or change the sandbox.
 *
 * @phpstan-import-type RetryStatusShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsMountPathConflictErrorObject\RetryStatus
 * @phpstan-import-type RetryStatusVariants from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsMountPathConflictErrorObject\RetryStatus
 *
 * @phpstan-type BetaManagedAgentsMountPathConflictErrorObjectShape = array{
 *   message: string,
 *   path: string|null,
 *   retryStatus: RetryStatusShape,
 *   type: 'mount_path_conflict_error',
 * }
 */
final class BetaManagedAgentsMountPathConflictErrorObject implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsMountPathConflictErrorObjectShape> */
    use SdkModel;

    /** @var 'mount_path_conflict_error' $type */
    #[Required(type: new ConstantOf('mount_path_conflict_error'))]
    public string $type = 'mount_path_conflict_error';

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
     * What the client should do next. Always `exhausted`. Create a new session with another path, or change the sandbox. This error can end a running turn with the stop reason `retries_exhausted`. If the session is already idle, it keeps its stop reason, and no `session.status_idle` event follows.
     *
     * @var RetryStatusVariants $retryStatus
     */
    #[Required('retry_status', union: RetryStatus::class)]
    public ManagedAgentsRetryStatusRetrying|ManagedAgentsRetryStatusExhausted|ManagedAgentsRetryStatusTerminal $retryStatus;

    /**
     * `new BetaManagedAgentsMountPathConflictErrorObject()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaManagedAgentsMountPathConflictErrorObject::with(
     *   message: ...,
     *   path: ...,
     *   retryStatus: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaManagedAgentsMountPathConflictErrorObject())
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
     * What the client should do next. Always `exhausted`. Create a new session with another path, or change the sandbox. This error can end a running turn with the stop reason `retries_exhausted`. If the session is already idle, it keeps its stop reason, and no `session.status_idle` event follows.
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
     * @param 'mount_path_conflict_error' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
