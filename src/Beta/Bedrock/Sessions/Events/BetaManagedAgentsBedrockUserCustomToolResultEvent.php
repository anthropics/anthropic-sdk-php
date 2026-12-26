<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsIAMUserActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsPersonActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsRoleActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsRootUserActor;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserCustomToolResultEvent\Content;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Event sent by the client providing the result of a custom tool execution.
 *
 * @phpstan-import-type ManagedAgentsCallerIdentityShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity
 * @phpstan-import-type ContentShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserCustomToolResultEvent\Content
 * @phpstan-import-type ManagedAgentsCallerIdentityVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity
 * @phpstan-import-type ContentVariants from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserCustomToolResultEvent\Content
 *
 * @phpstan-type BetaManagedAgentsBedrockUserCustomToolResultEventShape = array{
 *   id: string,
 *   customToolUseID: string,
 *   sentBy: ManagedAgentsCallerIdentityShape|null,
 *   type: 'user.custom_tool_result',
 *   content?: list<ContentShape>|null,
 *   isError?: bool|null,
 *   processedAt?: \DateTimeInterface|null,
 *   sessionThreadID?: string|null,
 * }
 */
final class BetaManagedAgentsBedrockUserCustomToolResultEvent implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsBedrockUserCustomToolResultEventShape> */
    use SdkModel;

    /** @var 'user.custom_tool_result' $type */
    #[Required(type: new ConstantOf('user.custom_tool_result'))]
    public string $type = 'user.custom_tool_result';

    /**
     * Unique identifier for this event.
     */
    #[Required]
    public string $id;

    /**
     * The id of the `agent.custom_tool_use` event this result corresponds to. A `session.status_idle` event's `stop_reason.event_ids` field can also list the id, but that event can come much later, or never.
     */
    #[Required('custom_tool_use_id')]
    public string $customToolUseID;

    /**
     * The caller that sent this event. Null when no sender was recorded.
     *
     * @var ManagedAgentsCallerIdentityVariants|null $sentBy
     */
    #[Required('sent_by', union: ManagedAgentsCallerIdentity::class)]
    public ManagedAgentsPersonActor|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $sentBy;

    /**
     * The result content returned by the tool.
     *
     * @var list<ContentVariants>|null $content
     */
    #[Optional(list: Content::class)]
    public ?array $content;

    /**
     * Whether the tool execution resulted in an error.
     */
    #[Optional('is_error')]
    public ?bool $isError;

    /**
     * Timestamp when this result was processed. Omitted while the event is queued.
     */
    #[Optional('processed_at')]
    public ?\DateTimeInterface $processedAt;

    /**
     * Set by the server to the subagent thread this result was routed to. Omitted when it was routed to the primary thread.
     */
    #[Optional('session_thread_id')]
    public ?string $sessionThreadID;

    /**
     * `new BetaManagedAgentsBedrockUserCustomToolResultEvent()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaManagedAgentsBedrockUserCustomToolResultEvent::with(
     *   id: ...,
     *   customToolUseID: ...,
     *   sentBy: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaManagedAgentsBedrockUserCustomToolResultEvent())
     *   ->withID(...)
     *   ->withCustomToolUseID(...)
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
     * @param ManagedAgentsCallerIdentityShape|null $sentBy
     * @param list<ContentShape>|null $content
     */
    public static function with(
        string $id,
        string $customToolUseID,
        ManagedAgentsPersonActor|array|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $sentBy,
        ?array $content = null,
        ?bool $isError = null,
        ?\DateTimeInterface $processedAt = null,
        ?string $sessionThreadID = null,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['customToolUseID'] = $customToolUseID;
        $self['sentBy'] = $sentBy;

        null !== $content && $self['content'] = $content;
        null !== $isError && $self['isError'] = $isError;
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
     * The id of the `agent.custom_tool_use` event this result corresponds to. A `session.status_idle` event's `stop_reason.event_ids` field can also list the id, but that event can come much later, or never.
     */
    public function withCustomToolUseID(string $customToolUseID): self
    {
        $self = clone $this;
        $self['customToolUseID'] = $customToolUseID;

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
     * @param 'user.custom_tool_result' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * The result content returned by the tool.
     *
     * @param list<ContentShape> $content
     */
    public function withContent(array $content): self
    {
        $self = clone $this;
        $self['content'] = $content;

        return $self;
    }

    /**
     * Whether the tool execution resulted in an error.
     */
    public function withIsError(bool $isError): self
    {
        $self = clone $this;
        $self['isError'] = $isError;

        return $self;
    }

    /**
     * Timestamp when this result was processed. Omitted while the event is queued.
     */
    public function withProcessedAt(\DateTimeInterface $processedAt): self
    {
        $self = clone $this;
        $self['processedAt'] = $processedAt;

        return $self;
    }

    /**
     * Set by the server to the subagent thread this result was routed to. Omitted when it was routed to the primary thread.
     */
    public function withSessionThreadID(string $sessionThreadID): self
    {
        $self = clone $this;
        $self['sessionThreadID'] = $sessionThreadID;

        return $self;
    }
}
