<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions;

use Anthropic\Beta\Agents\BetaManagedAgentsAWSRoleExecutionIdentity;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsIAMUserActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsPersonActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsRoleActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsRootUserActor;
use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSession\Status;
use Anthropic\Beta\Sessions\BetaManagedAgentsBudgetLimit;
use Anthropic\Beta\Sessions\BetaManagedAgentsOutcomeEvaluationResource;
use Anthropic\Beta\Sessions\BetaManagedAgentsSessionStats;
use Anthropic\Beta\Sessions\BetaManagedAgentsSessionUsage;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A Managed Agents `session` on Amazon Bedrock.
 *
 * @phpstan-import-type ManagedAgentsBedrockSessionAgentShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionAgent
 * @phpstan-import-type BetaManagedAgentsBudgetLimitShape from \Anthropic\Beta\Sessions\BetaManagedAgentsBudgetLimit
 * @phpstan-import-type ManagedAgentsCallerIdentityShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity
 * @phpstan-import-type BetaManagedAgentsOutcomeEvaluationResourceShape from \Anthropic\Beta\Sessions\BetaManagedAgentsOutcomeEvaluationResource
 * @phpstan-import-type ManagedAgentsBedrockSessionResourceShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionResource
 * @phpstan-import-type BetaManagedAgentsSessionStatsShape from \Anthropic\Beta\Sessions\BetaManagedAgentsSessionStats
 * @phpstan-import-type BetaManagedAgentsSessionUsageShape from \Anthropic\Beta\Sessions\BetaManagedAgentsSessionUsage
 * @phpstan-import-type BetaManagedAgentsAWSRoleExecutionIdentityShape from \Anthropic\Beta\Agents\BetaManagedAgentsAWSRoleExecutionIdentity
 * @phpstan-import-type ManagedAgentsCallerIdentityVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity
 * @phpstan-import-type ManagedAgentsBedrockSessionResourceVariants from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionResource
 *
 * @phpstan-type ManagedAgentsBedrockSessionShape = array{
 *   id: string,
 *   agent: ManagedAgentsBedrockSessionAgent|ManagedAgentsBedrockSessionAgentShape,
 *   archivedAt: \DateTimeInterface|null,
 *   budget: null|BetaManagedAgentsBudgetLimit|BetaManagedAgentsBudgetLimitShape,
 *   createdAt: \DateTimeInterface,
 *   createdBy: ManagedAgentsCallerIdentityShape|null,
 *   environmentID: string,
 *   metadata: array<string,string>,
 *   outcomeEvaluations: list<BetaManagedAgentsOutcomeEvaluationResource|BetaManagedAgentsOutcomeEvaluationResourceShape>,
 *   resourceARN: string|null,
 *   resources: list<ManagedAgentsBedrockSessionResourceShape>,
 *   stats: BetaManagedAgentsSessionStats|BetaManagedAgentsSessionStatsShape,
 *   status: Status|value-of<Status>,
 *   title: string|null,
 *   type: 'session',
 *   updatedAt: \DateTimeInterface,
 *   usage: BetaManagedAgentsSessionUsage|BetaManagedAgentsSessionUsageShape,
 *   workingDirectory: string,
 *   executionIdentity?: null|BetaManagedAgentsAWSRoleExecutionIdentity|BetaManagedAgentsAWSRoleExecutionIdentityShape,
 * }
 */
final class ManagedAgentsBedrockSession implements BaseModel
{
    /** @use SdkModel<ManagedAgentsBedrockSessionShape> */
    use SdkModel;

    /** @var 'session' $type */
    #[Required(type: new ConstantOf('session'))]
    public string $type = 'session';

    /**
     * Unique identifier of the session.
     */
    #[Required]
    public string $id;

    /**
     * The session's copy of its agent.
     */
    #[Required]
    public ManagedAgentsBedrockSessionAgent $agent;

    /**
     * When the session was archived. Null if not archived.
     */
    #[Required('archived_at')]
    public ?\DateTimeInterface $archivedAt;

    /**
     * The session's enforced spend ceiling, or null when no budget is set. The field can also be absent: read that as no budget.
     */
    #[Required]
    public ?BetaManagedAgentsBudgetLimit $budget;

    /**
     * When the session was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * The caller that created the session. Null when no creator was recorded.
     *
     * @var ManagedAgentsCallerIdentityVariants|null $createdBy
     */
    #[Required('created_by', union: ManagedAgentsCallerIdentity::class)]
    public ManagedAgentsPersonActor|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $createdBy;

    /**
     * ARN of the sandbox where the session's built-in tools run.
     */
    #[Required('environment_id')]
    public string $environmentID;

    /**
     * Arbitrary key-value metadata.
     *
     * @var array<string,string> $metadata
     */
    #[Required(map: 'string')]
    public array $metadata;

    /**
     * Per-outcome evaluation state. Amazon Bedrock does not support outcomes, so the list is empty unless the session already holds one.
     *
     * @var list<BetaManagedAgentsOutcomeEvaluationResource> $outcomeEvaluations
     */
    #[Required(
        'outcome_evaluations',
        list: BetaManagedAgentsOutcomeEvaluationResource::class,
    )]
    public array $outcomeEvaluations;

    /**
     * ARN of the session itself, not of an IAM role. It never changes. Null for a session that was created without one.
     */
    #[Required('resource_arn')]
    public ?string $resourceARN;

    /**
     * Resources of the session's sandbox. They cannot be changed after the session is created.
     *
     * @var list<ManagedAgentsBedrockSessionResourceVariants> $resources
     */
    #[Required(list: ManagedAgentsBedrockSessionResource::class)]
    public array $resources;

    /**
     * Timing statistics for the session.
     */
    #[Required]
    public BetaManagedAgentsSessionStats $stats;

    /**
     * Current status of the session.
     *
     * @var value-of<Status> $status
     */
    #[Required(enum: Status::class)]
    public string $status;

    /**
     * Human-readable session title. Null until set.
     */
    #[Required]
    public ?string $title;

    /**
     * When the session was last updated.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * Cumulative token usage for the session.
     */
    #[Required]
    public BetaManagedAgentsSessionUsage $usage;

    /**
     * Absolute path in the sandbox where the session's built-in tools start.
     */
    #[Required('working_directory')]
    public string $workingDirectory;

    /**
     * The IAM role that the session runs as, as an object: `{"type": "aws_role", "role_arn": "<role ARN>"}`. The role is set when the session is created and does not change. It is not the execution role of the sandbox that `environment_id` names. This field is null only for a session that was stored with no role, which no request can create.
     */
    #[Optional('execution_identity', nullable: true)]
    public ?BetaManagedAgentsAWSRoleExecutionIdentity $executionIdentity;

    /**
     * `new ManagedAgentsBedrockSession()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsBedrockSession::with(
     *   id: ...,
     *   agent: ...,
     *   archivedAt: ...,
     *   budget: ...,
     *   createdAt: ...,
     *   createdBy: ...,
     *   environmentID: ...,
     *   metadata: ...,
     *   outcomeEvaluations: ...,
     *   resourceARN: ...,
     *   resources: ...,
     *   stats: ...,
     *   status: ...,
     *   title: ...,
     *   updatedAt: ...,
     *   usage: ...,
     *   workingDirectory: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsBedrockSession())
     *   ->withID(...)
     *   ->withAgent(...)
     *   ->withArchivedAt(...)
     *   ->withBudget(...)
     *   ->withCreatedAt(...)
     *   ->withCreatedBy(...)
     *   ->withEnvironmentID(...)
     *   ->withMetadata(...)
     *   ->withOutcomeEvaluations(...)
     *   ->withResourceARN(...)
     *   ->withResources(...)
     *   ->withStats(...)
     *   ->withStatus(...)
     *   ->withTitle(...)
     *   ->withUpdatedAt(...)
     *   ->withUsage(...)
     *   ->withWorkingDirectory(...)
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
     * @param ManagedAgentsBedrockSessionAgent|ManagedAgentsBedrockSessionAgentShape $agent
     * @param BetaManagedAgentsBudgetLimit|BetaManagedAgentsBudgetLimitShape|null $budget
     * @param ManagedAgentsCallerIdentityShape|null $createdBy
     * @param array<string,string> $metadata
     * @param list<BetaManagedAgentsOutcomeEvaluationResource|BetaManagedAgentsOutcomeEvaluationResourceShape> $outcomeEvaluations
     * @param list<ManagedAgentsBedrockSessionResourceShape> $resources
     * @param BetaManagedAgentsSessionStats|BetaManagedAgentsSessionStatsShape $stats
     * @param Status|value-of<Status> $status
     * @param BetaManagedAgentsSessionUsage|BetaManagedAgentsSessionUsageShape $usage
     * @param BetaManagedAgentsAWSRoleExecutionIdentity|BetaManagedAgentsAWSRoleExecutionIdentityShape|null $executionIdentity
     */
    public static function with(
        string $id,
        ManagedAgentsBedrockSessionAgent|array $agent,
        ?\DateTimeInterface $archivedAt,
        BetaManagedAgentsBudgetLimit|array|null $budget,
        \DateTimeInterface $createdAt,
        ManagedAgentsPersonActor|array|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $createdBy,
        string $environmentID,
        array $metadata,
        array $outcomeEvaluations,
        ?string $resourceARN,
        array $resources,
        BetaManagedAgentsSessionStats|array $stats,
        Status|string $status,
        ?string $title,
        \DateTimeInterface $updatedAt,
        BetaManagedAgentsSessionUsage|array $usage,
        string $workingDirectory,
        BetaManagedAgentsAWSRoleExecutionIdentity|array|null $executionIdentity = null,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['agent'] = $agent;
        $self['archivedAt'] = $archivedAt;
        $self['budget'] = $budget;
        $self['createdAt'] = $createdAt;
        $self['createdBy'] = $createdBy;
        $self['environmentID'] = $environmentID;
        $self['metadata'] = $metadata;
        $self['outcomeEvaluations'] = $outcomeEvaluations;
        $self['resourceARN'] = $resourceARN;
        $self['resources'] = $resources;
        $self['stats'] = $stats;
        $self['status'] = $status;
        $self['title'] = $title;
        $self['updatedAt'] = $updatedAt;
        $self['usage'] = $usage;
        $self['workingDirectory'] = $workingDirectory;

        null !== $executionIdentity && $self['executionIdentity'] = $executionIdentity;

        return $self;
    }

    /**
     * Unique identifier of the session.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * The session's copy of its agent.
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
     * When the session was archived. Null if not archived.
     */
    public function withArchivedAt(?\DateTimeInterface $archivedAt): self
    {
        $self = clone $this;
        $self['archivedAt'] = $archivedAt;

        return $self;
    }

    /**
     * The session's enforced spend ceiling, or null when no budget is set. The field can also be absent: read that as no budget.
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
     * When the session was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * The caller that created the session. Null when no creator was recorded.
     *
     * @param ManagedAgentsCallerIdentityShape|null $createdBy
     */
    public function withCreatedBy(
        ManagedAgentsPersonActor|array|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $createdBy,
    ): self {
        $self = clone $this;
        $self['createdBy'] = $createdBy;

        return $self;
    }

    /**
     * ARN of the sandbox where the session's built-in tools run.
     */
    public function withEnvironmentID(string $environmentID): self
    {
        $self = clone $this;
        $self['environmentID'] = $environmentID;

        return $self;
    }

    /**
     * Arbitrary key-value metadata.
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
     * Per-outcome evaluation state. Amazon Bedrock does not support outcomes, so the list is empty unless the session already holds one.
     *
     * @param list<BetaManagedAgentsOutcomeEvaluationResource|BetaManagedAgentsOutcomeEvaluationResourceShape> $outcomeEvaluations
     */
    public function withOutcomeEvaluations(array $outcomeEvaluations): self
    {
        $self = clone $this;
        $self['outcomeEvaluations'] = $outcomeEvaluations;

        return $self;
    }

    /**
     * ARN of the session itself, not of an IAM role. It never changes. Null for a session that was created without one.
     */
    public function withResourceARN(?string $resourceARN): self
    {
        $self = clone $this;
        $self['resourceARN'] = $resourceARN;

        return $self;
    }

    /**
     * Resources of the session's sandbox. They cannot be changed after the session is created.
     *
     * @param list<ManagedAgentsBedrockSessionResourceShape> $resources
     */
    public function withResources(array $resources): self
    {
        $self = clone $this;
        $self['resources'] = $resources;

        return $self;
    }

    /**
     * Timing statistics for the session.
     *
     * @param BetaManagedAgentsSessionStats|BetaManagedAgentsSessionStatsShape $stats
     */
    public function withStats(BetaManagedAgentsSessionStats|array $stats): self
    {
        $self = clone $this;
        $self['stats'] = $stats;

        return $self;
    }

    /**
     * Current status of the session.
     *
     * @param Status|value-of<Status> $status
     */
    public function withStatus(Status|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * Human-readable session title. Null until set.
     */
    public function withTitle(?string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }

    /**
     * @param 'session' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * When the session was last updated.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * Cumulative token usage for the session.
     *
     * @param BetaManagedAgentsSessionUsage|BetaManagedAgentsSessionUsageShape $usage
     */
    public function withUsage(BetaManagedAgentsSessionUsage|array $usage): self
    {
        $self = clone $this;
        $self['usage'] = $usage;

        return $self;
    }

    /**
     * Absolute path in the sandbox where the session's built-in tools start.
     */
    public function withWorkingDirectory(string $workingDirectory): self
    {
        $self = clone $this;
        $self['workingDirectory'] = $workingDirectory;

        return $self;
    }

    /**
     * The IAM role that the session runs as, as an object: `{"type": "aws_role", "role_arn": "<role ARN>"}`. The role is set when the session is created and does not change. It is not the execution role of the sandbox that `environment_id` names. This field is null only for a session that was stored with no role, which no request can create.
     *
     * @param BetaManagedAgentsAWSRoleExecutionIdentity|BetaManagedAgentsAWSRoleExecutionIdentityShape|null $executionIdentity
     */
    public function withExecutionIdentity(
        BetaManagedAgentsAWSRoleExecutionIdentity|array|null $executionIdentity
    ): self {
        $self = clone $this;
        $self['executionIdentity'] = $executionIdentity;

        return $self;
    }
}
