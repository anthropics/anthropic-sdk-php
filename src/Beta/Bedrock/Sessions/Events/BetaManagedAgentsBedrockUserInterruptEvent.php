<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsIAMUserActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsPersonActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsRoleActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsRootUserActor;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * An interrupt event that pauses agent execution and returns control to the user.
 *
 * @phpstan-import-type ManagedAgentsCallerIdentityShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity
 * @phpstan-import-type ManagedAgentsCallerIdentityVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity
 *
 * @phpstan-type BetaManagedAgentsBedrockUserInterruptEventShape = array{
 *   id: string,
 *   sentBy: ManagedAgentsCallerIdentityShape|null,
 *   type: 'user.interrupt',
 *   processedAt?: \DateTimeInterface|null,
 *   sessionThreadID?: string|null,
 * }
 */
final class BetaManagedAgentsBedrockUserInterruptEvent implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsBedrockUserInterruptEventShape> */
    use SdkModel;

    /** @var 'user.interrupt' $type */
    #[Required(type: new ConstantOf('user.interrupt'))]
    public string $type = 'user.interrupt';

    /**
     * Unique identifier for this event.
     */
    #[Required]
    public string $id;

    /**
     * The caller that sent this event. Null when no sender was recorded.
     *
     * @var ManagedAgentsCallerIdentityVariants|null $sentBy
     */
    #[Required('sent_by', union: ManagedAgentsCallerIdentity::class)]
    public ManagedAgentsPersonActor|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $sentBy;

    /**
     * Timestamp when the interrupt was processed. Omitted while the event is queued.
     */
    #[Optional('processed_at')]
    public ?\DateTimeInterface $processedAt;

    /**
     * If absent, interrupts every non-archived thread in a multiagent session (or the primary alone in a single-agent session). If present, interrupts only the named thread.
     */
    #[Optional('session_thread_id')]
    public ?string $sessionThreadID;

    /**
     * `new BetaManagedAgentsBedrockUserInterruptEvent()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaManagedAgentsBedrockUserInterruptEvent::with(id: ..., sentBy: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaManagedAgentsBedrockUserInterruptEvent())->withID(...)->withSentBy(...)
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
     * @param ManagedAgentsCallerIdentityShape|null $sentBy
     */
    public static function with(
        string $id,
        ManagedAgentsPersonActor|array|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $sentBy,
        ?\DateTimeInterface $processedAt = null,
        ?string $sessionThreadID = null,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['sentBy'] = $sentBy;

        null !== $processedAt && $self['processedAt'] = $processedAt;
        null !== $sessionThreadID && $self['sessionThreadID'] = $sessionThreadID;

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
     * The caller that sent this event. Null when no sender was recorded.
     *
     * @param ManagedAgentsCallerIdentityShape|null $sentBy
     */
    public function withSentBy(
        ManagedAgentsPersonActor|array|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $sentBy,
    ): self {
        $self = clone $this;
        $self['sentBy'] = $sentBy;

        return $self;
    }

    /**
     * @param 'user.interrupt' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * Timestamp when the interrupt was processed. Omitted while the event is queued.
     */
    public function withProcessedAt(\DateTimeInterface $processedAt): self
    {
        $self = clone $this;
        $self['processedAt'] = $processedAt;

        return $self;
    }

    /**
     * If absent, interrupts every non-archived thread in a multiagent session (or the primary alone in a single-agent session). If present, interrupts only the named thread.
     */
    public function withSessionThreadID(string $sessionThreadID): self
    {
        $self = clone $this;
        $self['sessionThreadID'] = $sessionThreadID;

        return $self;
    }
}
