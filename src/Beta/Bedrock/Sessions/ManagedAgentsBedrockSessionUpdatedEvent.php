<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions;

use Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsIAMUserActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsPersonActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsRoleActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsRootUserActor;
use Anthropic\Beta\Sessions\BetaManagedAgentsBudgetLimit;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Emitted when a session update changed at least one field. The new configuration applies from the next turn.
 *
 * @phpstan-import-type ManagedAgentsCallerIdentityShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity
 * @phpstan-import-type ManagedAgentsBedrockSessionAgentShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionAgent
 * @phpstan-import-type BetaManagedAgentsBudgetLimitShape from \Anthropic\Beta\Sessions\BetaManagedAgentsBudgetLimit
 * @phpstan-import-type ManagedAgentsCallerIdentityVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity
 *
 * @phpstan-type ManagedAgentsBedrockSessionUpdatedEventShape = array{
 *   id: string,
 *   processedAt: \DateTimeInterface,
 *   sentBy: ManagedAgentsCallerIdentityShape|null,
 *   type: 'session.updated',
 *   agent?: null|ManagedAgentsBedrockSessionAgent|ManagedAgentsBedrockSessionAgentShape,
 *   budget?: null|BetaManagedAgentsBudgetLimit|BetaManagedAgentsBudgetLimitShape,
 *   metadata?: array<string,string>|null,
 *   title?: string|null,
 * }
 */
final class ManagedAgentsBedrockSessionUpdatedEvent implements BaseModel
{
    /** @use SdkModel<ManagedAgentsBedrockSessionUpdatedEventShape> */
    use SdkModel;

    /** @var 'session.updated' $type */
    #[Required(type: new ConstantOf('session.updated'))]
    public string $type = 'session.updated';

    /**
     * Unique identifier for this event.
     */
    #[Required]
    public string $id;

    /**
     * Timestamp when the update was applied.
     */
    #[Required('processed_at')]
    public \DateTimeInterface $processedAt;

    /**
     * The caller that made the update. Null when none was recorded.
     *
     * @var ManagedAgentsCallerIdentityVariants|null $sentBy
     */
    #[Required('sent_by', union: ManagedAgentsCallerIdentity::class)]
    public ManagedAgentsPersonActor|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $sentBy;

    /**
     * The session's effective agent configuration after the update. Present only when the update changed `agent` (tools or mcp_servers); when present it is the full materialised snapshot, not a diff.
     */
    #[Optional]
    public ?ManagedAgentsBedrockSessionAgent $agent;

    /**
     * The session's budget after the update: the new budget when set or replaced, or null when the update removed it. Present only when the update changed the budget.
     */
    #[Optional(nullable: true)]
    public ?BetaManagedAgentsBudgetLimit $budget;

    /**
     * The session's full metadata after the update, when this field has entries. If the field is absent or `{}`, the metadata did not change or was cleared. To get the metadata, read the session.
     *
     * @var array<string,string>|null $metadata
     */
    #[Optional(map: 'string')]
    public ?array $metadata;

    /**
     * The session's new title. Present only when the update changed it.
     */
    #[Optional]
    public ?string $title;

    /**
     * `new ManagedAgentsBedrockSessionUpdatedEvent()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsBedrockSessionUpdatedEvent::with(
     *   id: ...,
     *   processedAt: ...,
     *   sentBy: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsBedrockSessionUpdatedEvent())
     *   ->withID(...)
     *   ->withProcessedAt(...)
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
     * @param ManagedAgentsBedrockSessionAgent|ManagedAgentsBedrockSessionAgentShape|null $agent
     * @param BetaManagedAgentsBudgetLimit|BetaManagedAgentsBudgetLimitShape|null $budget
     * @param array<string,string>|null $metadata
     */
    public static function with(
        string $id,
        \DateTimeInterface $processedAt,
        ManagedAgentsPersonActor|array|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $sentBy,
        ManagedAgentsBedrockSessionAgent|array|null $agent = null,
        BetaManagedAgentsBudgetLimit|array|null $budget = null,
        ?array $metadata = null,
        ?string $title = null,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['processedAt'] = $processedAt;
        $self['sentBy'] = $sentBy;

        null !== $agent && $self['agent'] = $agent;
        null !== $budget && $self['budget'] = $budget;
        null !== $metadata && $self['metadata'] = $metadata;
        null !== $title && $self['title'] = $title;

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
     * Timestamp when the update was applied.
     */
    public function withProcessedAt(\DateTimeInterface $processedAt): self
    {
        $self = clone $this;
        $self['processedAt'] = $processedAt;

        return $self;
    }

    /**
     * The caller that made the update. Null when none was recorded.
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
     * @param 'session.updated' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * The session's effective agent configuration after the update. Present only when the update changed `agent` (tools or mcp_servers); when present it is the full materialised snapshot, not a diff.
     *
     * @param ManagedAgentsBedrockSessionAgent|ManagedAgentsBedrockSessionAgentShape $agent
     */
    public function withAgent(
        ManagedAgentsBedrockSessionAgent|array $agent
    ): self {
        $self = clone $this;
        $self['agent'] = $agent;

        return $self;
    }

    /**
     * The session's budget after the update: the new budget when set or replaced, or null when the update removed it. Present only when the update changed the budget.
     *
     * @param BetaManagedAgentsBudgetLimit|BetaManagedAgentsBudgetLimitShape|null $budget
     */
    public function withBudget(
        BetaManagedAgentsBudgetLimit|array|null $budget
    ): self {
        $self = clone $this;
        $self['budget'] = $budget;

        return $self;
    }

    /**
     * The session's full metadata after the update, when this field has entries. If the field is absent or `{}`, the metadata did not change or was cleared. To get the metadata, read the session.
     *
     * @param array<string,string> $metadata
     */
    public function withMetadata(array $metadata): self
    {
        $self = clone $this;
        $self['metadata'] = $metadata;

        return $self;
    }

    /**
     * The session's new title. Present only when the update changed it.
     */
    public function withTitle(string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }
}
