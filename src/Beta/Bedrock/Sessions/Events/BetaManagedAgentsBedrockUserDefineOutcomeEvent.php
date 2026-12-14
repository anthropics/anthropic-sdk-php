<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsIAMUserActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsPersonActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsRoleActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsRootUserActor;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserDefineOutcomeEvent\Rubric;
use Anthropic\Beta\Sessions\Events\ManagedAgentsFileRubric;
use Anthropic\Beta\Sessions\Events\ManagedAgentsTextRubric;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A stored `user.define_outcome` event. It holds the server-generated `outcome_id` that the `span.outcome_evaluation_*` events reference. Amazon Bedrock does not support outcomes: a request that sends this event fails with a 400 error. When the error has details, `error.details.error_code` is `feature_unsupported_on_platform`.
 *
 * @phpstan-import-type RubricShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserDefineOutcomeEvent\Rubric
 * @phpstan-import-type ManagedAgentsCallerIdentityShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity
 * @phpstan-import-type RubricVariants from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserDefineOutcomeEvent\Rubric
 * @phpstan-import-type ManagedAgentsCallerIdentityVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity
 *
 * @phpstan-type BetaManagedAgentsBedrockUserDefineOutcomeEventShape = array{
 *   id: string,
 *   description: string,
 *   maxIterations: int|null,
 *   outcomeID: string,
 *   processedAt: \DateTimeInterface,
 *   rubric: RubricShape,
 *   sentBy: ManagedAgentsCallerIdentityShape|null,
 *   type: 'user.define_outcome',
 * }
 */
final class BetaManagedAgentsBedrockUserDefineOutcomeEvent implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsBedrockUserDefineOutcomeEventShape> */
    use SdkModel;

    /** @var 'user.define_outcome' $type */
    #[Required(type: new ConstantOf('user.define_outcome'))]
    public string $type = 'user.define_outcome';

    /**
     * Unique identifier for this event.
     */
    #[Required]
    public string $id;

    /**
     * What the agent should produce. Copied from the input event.
     */
    #[Required]
    public string $description;

    /**
     * Evaluate-then-revise cycles before giving up. Null when the input event set none.
     */
    #[Required('max_iterations')]
    public ?int $maxIterations;

    /**
     * Server-generated `outc_` ID for this outcome. Referenced by `span.outcome_evaluation_*` events and the session's `outcome_evaluations` list.
     */
    #[Required('outcome_id')]
    public string $outcomeID;

    /**
     * The arrival time while the outcome waits, then the time the server processed the event.
     */
    #[Required('processed_at')]
    public \DateTimeInterface $processedAt;

    /**
     * How to grade the outcome.
     *
     * @var RubricVariants $rubric
     */
    #[Required(union: Rubric::class)]
    public ManagedAgentsFileRubric|ManagedAgentsTextRubric $rubric;

    /**
     * The caller that sent this event. Null when no sender was recorded.
     *
     * @var ManagedAgentsCallerIdentityVariants|null $sentBy
     */
    #[Required('sent_by', union: ManagedAgentsCallerIdentity::class)]
    public ManagedAgentsPersonActor|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $sentBy;

    /**
     * `new BetaManagedAgentsBedrockUserDefineOutcomeEvent()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaManagedAgentsBedrockUserDefineOutcomeEvent::with(
     *   id: ...,
     *   description: ...,
     *   maxIterations: ...,
     *   outcomeID: ...,
     *   processedAt: ...,
     *   rubric: ...,
     *   sentBy: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaManagedAgentsBedrockUserDefineOutcomeEvent())
     *   ->withID(...)
     *   ->withDescription(...)
     *   ->withMaxIterations(...)
     *   ->withOutcomeID(...)
     *   ->withProcessedAt(...)
     *   ->withRubric(...)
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
     * @param RubricShape $rubric
     * @param ManagedAgentsCallerIdentityShape|null $sentBy
     */
    public static function with(
        string $id,
        string $description,
        ?int $maxIterations,
        string $outcomeID,
        \DateTimeInterface $processedAt,
        ManagedAgentsFileRubric|array|ManagedAgentsTextRubric $rubric,
        ManagedAgentsPersonActor|array|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $sentBy,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['description'] = $description;
        $self['maxIterations'] = $maxIterations;
        $self['outcomeID'] = $outcomeID;
        $self['processedAt'] = $processedAt;
        $self['rubric'] = $rubric;
        $self['sentBy'] = $sentBy;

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
     * What the agent should produce. Copied from the input event.
     */
    public function withDescription(string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * Evaluate-then-revise cycles before giving up. Null when the input event set none.
     */
    public function withMaxIterations(?int $maxIterations): self
    {
        $self = clone $this;
        $self['maxIterations'] = $maxIterations;

        return $self;
    }

    /**
     * Server-generated `outc_` ID for this outcome. Referenced by `span.outcome_evaluation_*` events and the session's `outcome_evaluations` list.
     */
    public function withOutcomeID(string $outcomeID): self
    {
        $self = clone $this;
        $self['outcomeID'] = $outcomeID;

        return $self;
    }

    /**
     * The arrival time while the outcome waits, then the time the server processed the event.
     */
    public function withProcessedAt(\DateTimeInterface $processedAt): self
    {
        $self = clone $this;
        $self['processedAt'] = $processedAt;

        return $self;
    }

    /**
     * How to grade the outcome.
     *
     * @param RubricShape $rubric
     */
    public function withRubric(
        ManagedAgentsFileRubric|array|ManagedAgentsTextRubric $rubric
    ): self {
        $self = clone $this;
        $self['rubric'] = $rubric;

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
     * @param 'user.define_outcome' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
