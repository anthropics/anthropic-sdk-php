<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Threads;

use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionThreadAgent;
use Anthropic\Beta\Sessions\Threads\ManagedAgentsSessionThreadStats;
use Anthropic\Beta\Sessions\Threads\ManagedAgentsSessionThreadStatus;
use Anthropic\Beta\Sessions\Threads\ManagedAgentsSessionThreadUsage;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * An execution thread within a `session` on Amazon Bedrock. Each session has one primary thread plus zero or more child threads.
 *
 * @phpstan-import-type ManagedAgentsBedrockSessionThreadAgentShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionThreadAgent
 * @phpstan-import-type ManagedAgentsSessionThreadStatsShape from \Anthropic\Beta\Sessions\Threads\ManagedAgentsSessionThreadStats
 * @phpstan-import-type ManagedAgentsSessionThreadUsageShape from \Anthropic\Beta\Sessions\Threads\ManagedAgentsSessionThreadUsage
 *
 * @phpstan-type BetaManagedAgentsBedrockSessionThreadShape = array{
 *   id: string,
 *   agent: ManagedAgentsBedrockSessionThreadAgent|ManagedAgentsBedrockSessionThreadAgentShape,
 *   archivedAt: \DateTimeInterface|null,
 *   createdAt: \DateTimeInterface,
 *   parentThreadID: string|null,
 *   sessionID: string,
 *   stats: null|ManagedAgentsSessionThreadStats|ManagedAgentsSessionThreadStatsShape,
 *   status: ManagedAgentsSessionThreadStatus|value-of<ManagedAgentsSessionThreadStatus>,
 *   type: 'session_thread',
 *   updatedAt: \DateTimeInterface,
 *   usage: null|ManagedAgentsSessionThreadUsage|ManagedAgentsSessionThreadUsageShape,
 * }
 */
final class BetaManagedAgentsBedrockSessionThread implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsBedrockSessionThreadShape> */
    use SdkModel;

    /** @var 'session_thread' $type */
    #[Required(type: new ConstantOf('session_thread'))]
    public string $type = 'session_thread';

    /**
     * Unique identifier for this thread.
     */
    #[Required]
    public string $id;

    /**
     * Resolved agent definition for this thread. Snapshot of the agent at thread creation time.
     */
    #[Required]
    public ManagedAgentsBedrockSessionThreadAgent $agent;

    /**
     * When the thread was archived. Null if not archived.
     */
    #[Required('archived_at')]
    public ?\DateTimeInterface $archivedAt;

    /**
     * When the thread was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * Parent thread that spawned this thread. Null for the primary thread.
     */
    #[Required('parent_thread_id')]
    public ?string $parentThreadID;

    /**
     * The session this thread belongs to.
     */
    #[Required('session_id')]
    public string $sessionID;

    /**
     * Timing statistics for this thread. Null until the thread first runs.
     */
    #[Required]
    public ?ManagedAgentsSessionThreadStats $stats;

    /**
     * Current execution status of the thread.
     *
     * @var value-of<ManagedAgentsSessionThreadStatus> $status
     */
    #[Required(enum: ManagedAgentsSessionThreadStatus::class)]
    public string $status;

    /**
     * When the thread was last updated.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * Cumulative token usage for this thread. Null until the thread first runs.
     */
    #[Required]
    public ?ManagedAgentsSessionThreadUsage $usage;

    /**
     * `new BetaManagedAgentsBedrockSessionThread()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaManagedAgentsBedrockSessionThread::with(
     *   id: ...,
     *   agent: ...,
     *   archivedAt: ...,
     *   createdAt: ...,
     *   parentThreadID: ...,
     *   sessionID: ...,
     *   stats: ...,
     *   status: ...,
     *   updatedAt: ...,
     *   usage: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaManagedAgentsBedrockSessionThread())
     *   ->withID(...)
     *   ->withAgent(...)
     *   ->withArchivedAt(...)
     *   ->withCreatedAt(...)
     *   ->withParentThreadID(...)
     *   ->withSessionID(...)
     *   ->withStats(...)
     *   ->withStatus(...)
     *   ->withUpdatedAt(...)
     *   ->withUsage(...)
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
     * @param ManagedAgentsBedrockSessionThreadAgent|ManagedAgentsBedrockSessionThreadAgentShape $agent
     * @param ManagedAgentsSessionThreadStats|ManagedAgentsSessionThreadStatsShape|null $stats
     * @param ManagedAgentsSessionThreadStatus|value-of<ManagedAgentsSessionThreadStatus> $status
     * @param ManagedAgentsSessionThreadUsage|ManagedAgentsSessionThreadUsageShape|null $usage
     */
    public static function with(
        string $id,
        ManagedAgentsBedrockSessionThreadAgent|array $agent,
        ?\DateTimeInterface $archivedAt,
        \DateTimeInterface $createdAt,
        ?string $parentThreadID,
        string $sessionID,
        ManagedAgentsSessionThreadStats|array|null $stats,
        ManagedAgentsSessionThreadStatus|string $status,
        \DateTimeInterface $updatedAt,
        ManagedAgentsSessionThreadUsage|array|null $usage,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['agent'] = $agent;
        $self['archivedAt'] = $archivedAt;
        $self['createdAt'] = $createdAt;
        $self['parentThreadID'] = $parentThreadID;
        $self['sessionID'] = $sessionID;
        $self['stats'] = $stats;
        $self['status'] = $status;
        $self['updatedAt'] = $updatedAt;
        $self['usage'] = $usage;

        return $self;
    }

    /**
     * Unique identifier for this thread.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Resolved agent definition for this thread. Snapshot of the agent at thread creation time.
     *
     * @param ManagedAgentsBedrockSessionThreadAgent|ManagedAgentsBedrockSessionThreadAgentShape $agent
     */
    public function withAgent(
        ManagedAgentsBedrockSessionThreadAgent|array $agent
    ): self {
        $self = clone $this;
        $self['agent'] = $agent;

        return $self;
    }

    /**
     * When the thread was archived. Null if not archived.
     */
    public function withArchivedAt(?\DateTimeInterface $archivedAt): self
    {
        $self = clone $this;
        $self['archivedAt'] = $archivedAt;

        return $self;
    }

    /**
     * When the thread was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * Parent thread that spawned this thread. Null for the primary thread.
     */
    public function withParentThreadID(?string $parentThreadID): self
    {
        $self = clone $this;
        $self['parentThreadID'] = $parentThreadID;

        return $self;
    }

    /**
     * The session this thread belongs to.
     */
    public function withSessionID(string $sessionID): self
    {
        $self = clone $this;
        $self['sessionID'] = $sessionID;

        return $self;
    }

    /**
     * Timing statistics for this thread. Null until the thread first runs.
     *
     * @param ManagedAgentsSessionThreadStats|ManagedAgentsSessionThreadStatsShape|null $stats
     */
    public function withStats(
        ManagedAgentsSessionThreadStats|array|null $stats
    ): self {
        $self = clone $this;
        $self['stats'] = $stats;

        return $self;
    }

    /**
     * Current execution status of the thread.
     *
     * @param ManagedAgentsSessionThreadStatus|value-of<ManagedAgentsSessionThreadStatus> $status
     */
    public function withStatus(
        ManagedAgentsSessionThreadStatus|string $status
    ): self {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * @param 'session_thread' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * When the thread was last updated.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * Cumulative token usage for this thread. Null until the thread first runs.
     *
     * @param ManagedAgentsSessionThreadUsage|ManagedAgentsSessionThreadUsageShape|null $usage
     */
    public function withUsage(
        ManagedAgentsSessionThreadUsage|array|null $usage
    ): self {
        $self = clone $this;
        $self['usage'] = $usage;

        return $self;
    }
}
