<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions;

use Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsIAMUserActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsPersonActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsRoleActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsRootUserActor;
use Anthropic\Beta\Sessions\BetaManagedAgentsSystemContentBlock;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A mid-conversation system message event. Carries system-role content that is appended to the session as a `role: "system"` turn.
 *
 * @phpstan-import-type BetaManagedAgentsSystemContentBlockShape from \Anthropic\Beta\Sessions\BetaManagedAgentsSystemContentBlock
 * @phpstan-import-type ManagedAgentsCallerIdentityShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity
 * @phpstan-import-type ManagedAgentsCallerIdentityVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity
 *
 * @phpstan-type ManagedAgentsBedrockSystemMessageEventShape = array{
 *   id: string,
 *   content: list<BetaManagedAgentsSystemContentBlock|BetaManagedAgentsSystemContentBlockShape>,
 *   sentBy: ManagedAgentsCallerIdentityShape|null,
 *   type: 'system.message',
 *   processedAt?: \DateTimeInterface|null,
 * }
 */
final class ManagedAgentsBedrockSystemMessageEvent implements BaseModel
{
    /** @use SdkModel<ManagedAgentsBedrockSystemMessageEventShape> */
    use SdkModel;

    /** @var 'system.message' $type */
    #[Required(type: new ConstantOf('system.message'))]
    public string $type = 'system.message';

    /**
     * Unique identifier for this event.
     */
    #[Required]
    public string $id;

    /**
     * System content blocks. Text-only.
     *
     * @var list<BetaManagedAgentsSystemContentBlock> $content
     */
    #[Required(list: BetaManagedAgentsSystemContentBlock::class)]
    public array $content;

    /**
     * The caller that sent this event. Null when no sender was recorded.
     *
     * @var ManagedAgentsCallerIdentityVariants|null $sentBy
     */
    #[Required('sent_by', union: ManagedAgentsCallerIdentity::class)]
    public ManagedAgentsPersonActor|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $sentBy;

    /**
     * Timestamp when this system message was processed. Omitted while the event is queued.
     */
    #[Optional('processed_at')]
    public ?\DateTimeInterface $processedAt;

    /**
     * `new ManagedAgentsBedrockSystemMessageEvent()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsBedrockSystemMessageEvent::with(id: ..., content: ..., sentBy: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsBedrockSystemMessageEvent())
     *   ->withID(...)
     *   ->withContent(...)
     *   ->withSentBy(...)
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
     * @param list<BetaManagedAgentsSystemContentBlock|BetaManagedAgentsSystemContentBlockShape> $content
     * @param ManagedAgentsCallerIdentityShape|null $sentBy
     */
    public static function with(
        string $id,
        array $content,
        ManagedAgentsPersonActor|array|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $sentBy,
        ?\DateTimeInterface $processedAt = null,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['content'] = $content;
        $self['sentBy'] = $sentBy;

        null !== $processedAt && $self['processedAt'] = $processedAt;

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
     * System content blocks. Text-only.
     *
     * @param list<BetaManagedAgentsSystemContentBlock|BetaManagedAgentsSystemContentBlockShape> $content
     */
    public function withContent(array $content): self
    {
        $self = clone $this;
        $self['content'] = $content;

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
     * @param 'system.message' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * Timestamp when this system message was processed. Omitted while the event is queued.
     */
    public function withProcessedAt(\DateTimeInterface $processedAt): self
    {
        $self = clone $this;
        $self['processedAt'] = $processedAt;

        return $self;
    }
}
