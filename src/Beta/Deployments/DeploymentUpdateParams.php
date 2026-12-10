<?php

declare(strict_types=1);

namespace Anthropic\Beta\Deployments;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Deployments\DeploymentUpdateParams\Resource;
use Anthropic\Beta\Sessions\BetaManagedAgentsAgentParams;
use Anthropic\Beta\Sessions\BetaManagedAgentsBudgetLimit;
use Anthropic\Beta\Sessions\BetaManagedAgentsSessionAsyncToolsDisabledParams;
use Anthropic\Beta\Sessions\BetaManagedAgentsSessionAsyncToolsEnabledParams;
use Anthropic\Beta\Sessions\BetaManagedAgentsSessionAsyncToolsParams;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\MapOf;

/**
 * Update Deployment
 *
 * @see Anthropic\Services\Beta\DeploymentsService::update()
 *
 * @phpstan-import-type AgentShape from \Anthropic\Beta\Deployments\DeploymentUpdateParams\Agent
 * @phpstan-import-type BetaManagedAgentsSessionAsyncToolsParamsShape from \Anthropic\Beta\Sessions\BetaManagedAgentsSessionAsyncToolsParams
 * @phpstan-import-type BetaManagedAgentsBudgetLimitShape from \Anthropic\Beta\Sessions\BetaManagedAgentsBudgetLimit
 * @phpstan-import-type BetaManagedAgentsDeploymentInitialEventParamsShape from \Anthropic\Beta\Deployments\BetaManagedAgentsDeploymentInitialEventParams
 * @phpstan-import-type ResourceShape from \Anthropic\Beta\Deployments\DeploymentUpdateParams\Resource
 * @phpstan-import-type BetaManagedAgentsScheduleParamsShape from \Anthropic\Beta\Deployments\BetaManagedAgentsScheduleParams
 * @phpstan-import-type AgentVariants from \Anthropic\Beta\Deployments\DeploymentUpdateParams\Agent
 * @phpstan-import-type BetaManagedAgentsSessionAsyncToolsParamsVariants from \Anthropic\Beta\Sessions\BetaManagedAgentsSessionAsyncToolsParams
 * @phpstan-import-type BetaManagedAgentsDeploymentInitialEventParamsVariants from \Anthropic\Beta\Deployments\BetaManagedAgentsDeploymentInitialEventParams
 * @phpstan-import-type ResourceVariants from \Anthropic\Beta\Deployments\DeploymentUpdateParams\Resource
 *
 * @phpstan-type DeploymentUpdateParamsShape = array{
 *   agent?: AgentShape|null,
 *   asyncTools?: BetaManagedAgentsSessionAsyncToolsParamsShape|null,
 *   budget?: null|BetaManagedAgentsBudgetLimit|BetaManagedAgentsBudgetLimitShape,
 *   description?: string|null,
 *   environmentID?: string|null,
 *   initialEvents?: list<BetaManagedAgentsDeploymentInitialEventParamsShape>|null,
 *   metadata?: array<string,string|null>|null,
 *   name?: string|null,
 *   resources?: list<ResourceShape>|null,
 *   schedule?: null|BetaManagedAgentsScheduleParams|BetaManagedAgentsScheduleParamsShape,
 *   vaultIDs?: list<string>|null,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 *   workspaceID?: string|null,
 * }
 */
final class DeploymentUpdateParams implements BaseModel
{
    /** @use SdkModel<DeploymentUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Agent to deploy. Accepts the `agent` ID string, which re-pins to the latest version, or an `agent` object with both id and version specified. Omit to preserve. Cannot be cleared.
     *
     * @var AgentVariants|null $agent
     */
    #[Optional]
    public string|BetaManagedAgentsAgentParams|null $agent;

    /**
     * Whether the agent in future sessions can keep working and respond to messages while its tool calls run. With `enabled`, the request gets a 400 if a model that the agent can use does not support async tools. Omit to preserve; cannot be null. Applies from the next run.
     *
     * @var BetaManagedAgentsSessionAsyncToolsParamsVariants|null $asyncTools
     */
    #[Optional(
        'async_tools',
        union: BetaManagedAgentsSessionAsyncToolsParams::class,
    )]
    public BetaManagedAgentsSessionAsyncToolsEnabledParams|BetaManagedAgentsSessionAsyncToolsDisabledParams|null $asyncTools;

    /**
     * Spend ceiling for future sessions. Full replacement. Omit to preserve; send null to clear (sessions created afterwards are uncapped). The deployment agent's model must have a public list price, or the request is rejected; a multiagent roster is re-validated in full when each fire copies the cap, which fails closed the same way.
     */
    #[Optional(nullable: true)]
    public ?BetaManagedAgentsBudgetLimit $budget;

    /**
     * Description. Omit to preserve; send empty string or null to clear.
     */
    #[Optional(nullable: true)]
    public ?string $description;

    /**
     * ID of the `environment` where sessions run. Omit to preserve. Cannot be cleared.
     */
    #[Optional('environment_id')]
    public ?string $environmentID;

    /**
     * Initial events. Full replacement. Omit to preserve. Cannot be cleared. At least 1, maximum 50.
     *
     * @var list<BetaManagedAgentsDeploymentInitialEventParamsVariants>|null $initialEvents
     */
    #[Optional(
        'initial_events',
        list: BetaManagedAgentsDeploymentInitialEventParams::class,
    )]
    public ?array $initialEvents;

    /**
     * Metadata patch. Set a key to a string to upsert it, or to null to delete it. Omit the field to preserve. The stored bag is limited to 16 keys (up to 64 chars each) with values up to 512 chars.
     *
     * @var array<string,string|null>|null $metadata
     */
    #[Optional(type: new MapOf('string', nullable: true), nullable: true)]
    public ?array $metadata;

    /**
     * Human-readable name. Must be non-empty. Omit to preserve. Cannot be cleared.
     */
    #[Optional]
    public ?string $name;

    /**
     * Session resources. Full replacement. Omit to preserve; send empty array or null to clear. Maximum 500.
     *
     * @var list<ResourceVariants>|null $resources
     */
    #[Optional(list: Resource::class, nullable: true)]
    public ?array $resources;

    /**
     * Cron schedule. Full replacement. Omit to preserve; send null to clear (revert to manual-only).
     */
    #[Optional(nullable: true)]
    public ?BetaManagedAgentsScheduleParams $schedule;

    /**
     * Vault IDs. Full replacement. Omit to preserve; send empty array or null to clear. Maximum 50.
     *
     * @var list<string>|null $vaultIDs
     */
    #[Optional('vault_ids', list: 'string', nullable: true)]
    public ?array $vaultIDs;

    /**
     * This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     *
     * @var list<string|value-of<AnthropicBeta>>|null $betas
     */
    #[Optional(list: AnthropicBeta::class)]
    public ?array $betas;

    /**
     * Optional header to select the Workspace for this request. The value is a Workspace ID (for example, `wrkspc_011CZkZaBF1tNoB5wlCeusgy`).
     *
     * Only needed for credentials that can act on more than one Workspace. A credential that belongs to a specific Workspace may omit it; if sent, it must match that Workspace.
     */
    #[Optional]
    public ?string $workspaceID;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param AgentShape|null $agent
     * @param BetaManagedAgentsSessionAsyncToolsParamsShape|null $asyncTools
     * @param BetaManagedAgentsBudgetLimit|BetaManagedAgentsBudgetLimitShape|null $budget
     * @param list<BetaManagedAgentsDeploymentInitialEventParamsShape>|null $initialEvents
     * @param array<string,string|null>|null $metadata
     * @param list<ResourceShape>|null $resources
     * @param BetaManagedAgentsScheduleParams|BetaManagedAgentsScheduleParamsShape|null $schedule
     * @param list<string>|null $vaultIDs
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(
        string|BetaManagedAgentsAgentParams|array|null $agent = null,
        BetaManagedAgentsSessionAsyncToolsEnabledParams|array|BetaManagedAgentsSessionAsyncToolsDisabledParams|null $asyncTools = null,
        BetaManagedAgentsBudgetLimit|array|null $budget = null,
        ?string $description = null,
        ?string $environmentID = null,
        ?array $initialEvents = null,
        ?array $metadata = null,
        ?string $name = null,
        ?array $resources = null,
        BetaManagedAgentsScheduleParams|array|null $schedule = null,
        ?array $vaultIDs = null,
        ?array $betas = null,
        ?string $workspaceID = null,
    ): self {
        $self = new self;

        null !== $agent && $self['agent'] = $agent;
        null !== $asyncTools && $self['asyncTools'] = $asyncTools;
        null !== $budget && $self['budget'] = $budget;
        null !== $description && $self['description'] = $description;
        null !== $environmentID && $self['environmentID'] = $environmentID;
        null !== $initialEvents && $self['initialEvents'] = $initialEvents;
        null !== $metadata && $self['metadata'] = $metadata;
        null !== $name && $self['name'] = $name;
        null !== $resources && $self['resources'] = $resources;
        null !== $schedule && $self['schedule'] = $schedule;
        null !== $vaultIDs && $self['vaultIDs'] = $vaultIDs;
        null !== $betas && $self['betas'] = $betas;
        null !== $workspaceID && $self['workspaceID'] = $workspaceID;

        return $self;
    }

    /**
     * Agent to deploy. Accepts the `agent` ID string, which re-pins to the latest version, or an `agent` object with both id and version specified. Omit to preserve. Cannot be cleared.
     *
     * @param AgentShape $agent
     */
    public function withAgent(
        string|BetaManagedAgentsAgentParams|array $agent
    ): self {
        $self = clone $this;
        $self['agent'] = $agent;

        return $self;
    }

    /**
     * Whether the agent in future sessions can keep working and respond to messages while its tool calls run. With `enabled`, the request gets a 400 if a model that the agent can use does not support async tools. Omit to preserve; cannot be null. Applies from the next run.
     *
     * @param BetaManagedAgentsSessionAsyncToolsParamsShape $asyncTools
     */
    public function withAsyncTools(
        BetaManagedAgentsSessionAsyncToolsEnabledParams|array|BetaManagedAgentsSessionAsyncToolsDisabledParams $asyncTools,
    ): self {
        $self = clone $this;
        $self['asyncTools'] = $asyncTools;

        return $self;
    }

    /**
     * Spend ceiling for future sessions. Full replacement. Omit to preserve; send null to clear (sessions created afterwards are uncapped). The deployment agent's model must have a public list price, or the request is rejected; a multiagent roster is re-validated in full when each fire copies the cap, which fails closed the same way.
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
     * Description. Omit to preserve; send empty string or null to clear.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * ID of the `environment` where sessions run. Omit to preserve. Cannot be cleared.
     */
    public function withEnvironmentID(string $environmentID): self
    {
        $self = clone $this;
        $self['environmentID'] = $environmentID;

        return $self;
    }

    /**
     * Initial events. Full replacement. Omit to preserve. Cannot be cleared. At least 1, maximum 50.
     *
     * @param list<BetaManagedAgentsDeploymentInitialEventParamsShape> $initialEvents
     */
    public function withInitialEvents(array $initialEvents): self
    {
        $self = clone $this;
        $self['initialEvents'] = $initialEvents;

        return $self;
    }

    /**
     * Metadata patch. Set a key to a string to upsert it, or to null to delete it. Omit the field to preserve. The stored bag is limited to 16 keys (up to 64 chars each) with values up to 512 chars.
     *
     * @param array<string,string|null>|null $metadata
     */
    public function withMetadata(?array $metadata): self
    {
        $self = clone $this;
        $self['metadata'] = $metadata;

        return $self;
    }

    /**
     * Human-readable name. Must be non-empty. Omit to preserve. Cannot be cleared.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Session resources. Full replacement. Omit to preserve; send empty array or null to clear. Maximum 500.
     *
     * @param list<ResourceShape>|null $resources
     */
    public function withResources(?array $resources): self
    {
        $self = clone $this;
        $self['resources'] = $resources;

        return $self;
    }

    /**
     * Cron schedule. Full replacement. Omit to preserve; send null to clear (revert to manual-only).
     *
     * @param BetaManagedAgentsScheduleParams|BetaManagedAgentsScheduleParamsShape|null $schedule
     */
    public function withSchedule(
        BetaManagedAgentsScheduleParams|array|null $schedule
    ): self {
        $self = clone $this;
        $self['schedule'] = $schedule;

        return $self;
    }

    /**
     * Vault IDs. Full replacement. Omit to preserve; send empty array or null to clear. Maximum 50.
     *
     * @param list<string>|null $vaultIDs
     */
    public function withVaultIDs(?array $vaultIDs): self
    {
        $self = clone $this;
        $self['vaultIDs'] = $vaultIDs;

        return $self;
    }

    /**
     * This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     *
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas
     */
    public function withBetas(array $betas): self
    {
        $self = clone $this;
        $self['betas'] = $betas;

        return $self;
    }

    /**
     * Optional header to select the Workspace for this request. The value is a Workspace ID (for example, `wrkspc_011CZkZaBF1tNoB5wlCeusgy`).
     *
     * Only needed for credentials that can act on more than one Workspace. A credential that belongs to a specific Workspace may omit it; if sent, it must match that Workspace.
     */
    public function withWorkspaceID(string $workspaceID): self
    {
        $self = clone $this;
        $self['workspaceID'] = $workspaceID;

        return $self;
    }
}
