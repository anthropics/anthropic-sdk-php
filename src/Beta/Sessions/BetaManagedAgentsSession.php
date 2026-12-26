<?php

declare(strict_types=1);

namespace Anthropic\Beta\Sessions;

use Anthropic\Beta\Sessions\BetaManagedAgentsSession\Status;
use Anthropic\Beta\Sessions\Resources\ManagedAgentsSessionResource;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A Managed Agents `session`.
 *
 * @phpstan-import-type BetaManagedAgentsSessionAgentShape from \Anthropic\Beta\Sessions\BetaManagedAgentsSessionAgent
 * @phpstan-import-type BetaManagedAgentsSessionAsyncToolsShape from \Anthropic\Beta\Sessions\BetaManagedAgentsSessionAsyncTools
 * @phpstan-import-type BetaManagedAgentsBudgetLimitShape from \Anthropic\Beta\Sessions\BetaManagedAgentsBudgetLimit
 * @phpstan-import-type BetaManagedAgentsOutcomeEvaluationResourceShape from \Anthropic\Beta\Sessions\BetaManagedAgentsOutcomeEvaluationResource
 * @phpstan-import-type ManagedAgentsSessionResourceShape from \Anthropic\Beta\Sessions\Resources\ManagedAgentsSessionResource
 * @phpstan-import-type BetaManagedAgentsSessionStatsShape from \Anthropic\Beta\Sessions\BetaManagedAgentsSessionStats
 * @phpstan-import-type BetaManagedAgentsSessionUsageShape from \Anthropic\Beta\Sessions\BetaManagedAgentsSessionUsage
 * @phpstan-import-type BetaManagedAgentsSessionAsyncToolsVariants from \Anthropic\Beta\Sessions\BetaManagedAgentsSessionAsyncTools
 * @phpstan-import-type ManagedAgentsSessionResourceVariants from \Anthropic\Beta\Sessions\Resources\ManagedAgentsSessionResource
 *
 * @phpstan-type BetaManagedAgentsSessionShape = array{
 *   id: string,
 *   agent: BetaManagedAgentsSessionAgent|BetaManagedAgentsSessionAgentShape,
 *   archivedAt: \DateTimeInterface|null,
 *   asyncTools: BetaManagedAgentsSessionAsyncToolsShape,
 *   budget: null|BetaManagedAgentsBudgetLimit|BetaManagedAgentsBudgetLimitShape,
 *   createdAt: \DateTimeInterface,
 *   environmentID: string,
 *   metadata: array<string,string>,
 *   outcomeEvaluations: list<BetaManagedAgentsOutcomeEvaluationResource|BetaManagedAgentsOutcomeEvaluationResourceShape>,
 *   resources: list<ManagedAgentsSessionResourceShape>,
 *   stats: BetaManagedAgentsSessionStats|BetaManagedAgentsSessionStatsShape,
 *   status: Status|value-of<Status>,
 *   title: string|null,
 *   type: 'session',
 *   updatedAt: \DateTimeInterface,
 *   usage: BetaManagedAgentsSessionUsage|BetaManagedAgentsSessionUsageShape,
 *   vaultIDs: list<string>,
 *   deploymentID?: string|null,
 * }
 */
final class BetaManagedAgentsSession implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsSessionShape> */
    use SdkModel;

    /** @var 'session' $type */
    #[Required(type: new ConstantOf('session'))]
    public string $type = 'session';

    #[Required]
    public string $id;

    /**
     * Resolved `agent` definition for a `session`. Snapshot of the `agent` at `session` creation time.
     */
    #[Required]
    public BetaManagedAgentsSessionAgent $agent;

    /**
     * When the session was archived. Null if not archived.
     */
    #[Required('archived_at')]
    public ?\DateTimeInterface $archivedAt;

    /**
     * Whether the agent can keep working and respond to messages while its tool calls run.
     *
     * @var BetaManagedAgentsSessionAsyncToolsVariants $asyncTools
     */
    #[Required('async_tools', union: BetaManagedAgentsSessionAsyncTools::class)]
    public BetaManagedAgentsSessionAsyncToolsEnabled|BetaManagedAgentsSessionAsyncToolsDisabled $asyncTools;

    /**
     * The session's enforced spend ceiling, or null when no budget is set.
     */
    #[Required]
    public ?BetaManagedAgentsBudgetLimit $budget;

    /**
     * A timestamp in RFC 3339 format
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    #[Required('environment_id')]
    public string $environmentID;

    /** @var array<string,string> $metadata */
    #[Required(map: 'string')]
    public array $metadata;

    /**
     * Per-outcome evaluation state. One entry per `define_outcome` event sent to the session.
     *
     * @var list<BetaManagedAgentsOutcomeEvaluationResource> $outcomeEvaluations
     */
    #[Required(
        'outcome_evaluations',
        list: BetaManagedAgentsOutcomeEvaluationResource::class,
    )]
    public array $outcomeEvaluations;

    /** @var list<ManagedAgentsSessionResourceVariants> $resources */
    #[Required(list: ManagedAgentsSessionResource::class)]
    public array $resources;

    /**
     * Timing statistics for the session.
     */
    #[Required]
    public BetaManagedAgentsSessionStats $stats;

    /** @var value-of<Status> $status */
    #[Required(enum: Status::class)]
    public string $status;

    #[Required]
    public ?string $title;

    /**
     * A timestamp in RFC 3339 format
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * Cumulative token usage for the session.
     */
    #[Required]
    public BetaManagedAgentsSessionUsage $usage;

    /**
     * Vault IDs attached to the session at creation. Empty when no vaults were supplied.
     *
     * @var list<string> $vaultIDs
     */
    #[Required('vault_ids', list: 'string')]
    public array $vaultIDs;

    /**
     * Deployment ID when the session was created from a deployment reference. Null otherwise.
     */
    #[Optional('deployment_id', nullable: true)]
    public ?string $deploymentID;

    /**
     * `new BetaManagedAgentsSession()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaManagedAgentsSession::with(
     *   id: ...,
     *   agent: ...,
     *   archivedAt: ...,
     *   asyncTools: ...,
     *   budget: ...,
     *   createdAt: ...,
     *   environmentID: ...,
     *   metadata: ...,
     *   outcomeEvaluations: ...,
     *   resources: ...,
     *   stats: ...,
     *   status: ...,
     *   title: ...,
     *   updatedAt: ...,
     *   usage: ...,
     *   vaultIDs: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaManagedAgentsSession())
     *   ->withID(...)
     *   ->withAgent(...)
     *   ->withArchivedAt(...)
     *   ->withAsyncTools(...)
     *   ->withBudget(...)
     *   ->withCreatedAt(...)
     *   ->withEnvironmentID(...)
     *   ->withMetadata(...)
     *   ->withOutcomeEvaluations(...)
     *   ->withResources(...)
     *   ->withStats(...)
     *   ->withStatus(...)
     *   ->withTitle(...)
     *   ->withUpdatedAt(...)
     *   ->withUsage(...)
     *   ->withVaultIDs(...)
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
     * @param BetaManagedAgentsSessionAgent|BetaManagedAgentsSessionAgentShape $agent
     * @param BetaManagedAgentsSessionAsyncToolsShape $asyncTools
     * @param BetaManagedAgentsBudgetLimit|BetaManagedAgentsBudgetLimitShape|null $budget
     * @param array<string,string> $metadata
     * @param list<BetaManagedAgentsOutcomeEvaluationResource|BetaManagedAgentsOutcomeEvaluationResourceShape> $outcomeEvaluations
     * @param list<ManagedAgentsSessionResourceShape> $resources
     * @param BetaManagedAgentsSessionStats|BetaManagedAgentsSessionStatsShape $stats
     * @param Status|value-of<Status> $status
     * @param BetaManagedAgentsSessionUsage|BetaManagedAgentsSessionUsageShape $usage
     * @param list<string> $vaultIDs
     */
    public static function with(
        string $id,
        BetaManagedAgentsSessionAgent|array $agent,
        ?\DateTimeInterface $archivedAt,
        BetaManagedAgentsSessionAsyncToolsEnabled|array|BetaManagedAgentsSessionAsyncToolsDisabled $asyncTools,
        BetaManagedAgentsBudgetLimit|array|null $budget,
        \DateTimeInterface $createdAt,
        string $environmentID,
        array $metadata,
        array $outcomeEvaluations,
        array $resources,
        BetaManagedAgentsSessionStats|array $stats,
        Status|string $status,
        ?string $title,
        \DateTimeInterface $updatedAt,
        BetaManagedAgentsSessionUsage|array $usage,
        array $vaultIDs,
        ?string $deploymentID = null,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['agent'] = $agent;
        $self['archivedAt'] = $archivedAt;
        $self['asyncTools'] = $asyncTools;
        $self['budget'] = $budget;
        $self['createdAt'] = $createdAt;
        $self['environmentID'] = $environmentID;
        $self['metadata'] = $metadata;
        $self['outcomeEvaluations'] = $outcomeEvaluations;
        $self['resources'] = $resources;
        $self['stats'] = $stats;
        $self['status'] = $status;
        $self['title'] = $title;
        $self['updatedAt'] = $updatedAt;
        $self['usage'] = $usage;
        $self['vaultIDs'] = $vaultIDs;

        null !== $deploymentID && $self['deploymentID'] = $deploymentID;

        return $self;
    }

    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Resolved `agent` definition for a `session`. Snapshot of the `agent` at `session` creation time.
     *
     * @param BetaManagedAgentsSessionAgent|BetaManagedAgentsSessionAgentShape $agent
     */
    public function withAgent(BetaManagedAgentsSessionAgent|array $agent): self
    {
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
     * Whether the agent can keep working and respond to messages while its tool calls run.
     *
     * @param BetaManagedAgentsSessionAsyncToolsShape $asyncTools
     */
    public function withAsyncTools(
        BetaManagedAgentsSessionAsyncToolsEnabled|array|BetaManagedAgentsSessionAsyncToolsDisabled $asyncTools,
    ): self {
        $self = clone $this;
        $self['asyncTools'] = $asyncTools;

        return $self;
    }

    /**
     * The session's enforced spend ceiling, or null when no budget is set.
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
     * A timestamp in RFC 3339 format
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    public function withEnvironmentID(string $environmentID): self
    {
        $self = clone $this;
        $self['environmentID'] = $environmentID;

        return $self;
    }

    /**
     * @param array<string,string> $metadata
     */
    public function withMetadata(array $metadata): self
    {
        $self = clone $this;
        $self['metadata'] = $metadata;

        return $self;
    }

    /**
     * Per-outcome evaluation state. One entry per `define_outcome` event sent to the session.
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
     * @param list<ManagedAgentsSessionResourceShape> $resources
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
     * @param Status|value-of<Status> $status
     */
    public function withStatus(Status|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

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
     * A timestamp in RFC 3339 format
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
     * Vault IDs attached to the session at creation. Empty when no vaults were supplied.
     *
     * @param list<string> $vaultIDs
     */
    public function withVaultIDs(array $vaultIDs): self
    {
        $self = clone $this;
        $self['vaultIDs'] = $vaultIDs;

        return $self;
    }

    /**
     * Deployment ID when the session was created from a deployment reference. Null otherwise.
     */
    public function withDeploymentID(?string $deploymentID): self
    {
        $self = clone $this;
        $self['deploymentID'] = $deploymentID;

        return $self;
    }
}
