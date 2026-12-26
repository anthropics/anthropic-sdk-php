<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Sessions\BetaManagedAgentsBudgetLimit;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\MapOf;

/**
 * Update Session
 *
 * @see Anthropic\Services\Beta\Bedrock\BedrockSessionsService::update()
 *
 * @phpstan-import-type ManagedAgentsBedrockSessionAgentUpdateShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionAgentUpdate
 * @phpstan-import-type BetaManagedAgentsBudgetLimitShape from \Anthropic\Beta\Sessions\BetaManagedAgentsBudgetLimit
 *
 * @phpstan-type BedrockSessionUpdateParamsShape = array{
 *   agent?: null|ManagedAgentsBedrockSessionAgentUpdate|ManagedAgentsBedrockSessionAgentUpdateShape,
 *   budget?: null|BetaManagedAgentsBudgetLimit|BetaManagedAgentsBudgetLimitShape,
 *   metadata?: array<string,string|null>|null,
 *   title?: string|null,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class BedrockSessionUpdateParams implements BaseModel
{
    /** @use SdkModel<BedrockSessionUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Agent configuration update. Only `tools` and `mcp_servers` are updatable mid-session. The session must not be running. Null is treated as absent.
     */
    #[Optional(nullable: true)]
    public ?ManagedAgentsBedrockSessionAgentUpdate $agent;

    /**
     * Enforced spend ceiling for the session. Set an object to replace the budget of a session that was created with one, or `null` to remove it; omit this field to keep the budget. A budget cannot be added to a session created without one, and a removed budget cannot be re-added. You can change the budget until the session is terminated. An object fails with a 400 error if its `max_list_cost` is at or below the session's consumed list cost, or if the session has used a model that has no list price. `null` skips those two checks, and changes nothing on a session that has no budget. A change restarts the work that the budget stopped, with no new event from the client. In a session that has an `s3_mount` or `s3_object` resource, restarting the work also starts the sandbox if none is running. If the sandbox does not start, the update still succeeds. In such a session, `session.error` events report a failed mount or copy, or a `working_directory` that cannot be created, and can report other causes. If the service does not support this field, the request fails with a 400 error that names `budget`, even with `null`, and nothing is saved. A retry does not help. To make the other changes, send the request again without this field. The session's budget then stays as it was.
     */
    #[Optional(nullable: true)]
    public ?BetaManagedAgentsBudgetLimit $budget;

    /**
     * Changes to the metadata. Set a key to a string to add or replace it, or to null to delete it. Omit this field to keep the metadata as it is. Do not set the whole field to null. It does not clear the metadata: the service either ignores the null or fails the request with a 400 error and saves nothing. To clear the metadata, set each key to null.
     *
     * @var array<string,string|null>|null $metadata
     */
    #[Optional(type: new MapOf('string', nullable: true), nullable: true)]
    public ?array $metadata;

    /**
     * Human-readable session title. Null leaves the title unchanged.
     */
    #[Optional(nullable: true)]
    public ?string $title;

    /**
     * This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     *
     * @var list<string|value-of<AnthropicBeta>>|null $betas
     */
    #[Optional(list: AnthropicBeta::class)]
    public ?array $betas;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param ManagedAgentsBedrockSessionAgentUpdate|ManagedAgentsBedrockSessionAgentUpdateShape|null $agent
     * @param BetaManagedAgentsBudgetLimit|BetaManagedAgentsBudgetLimitShape|null $budget
     * @param array<string,string|null>|null $metadata
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(
        ManagedAgentsBedrockSessionAgentUpdate|array|null $agent = null,
        BetaManagedAgentsBudgetLimit|array|null $budget = null,
        ?array $metadata = null,
        ?string $title = null,
        ?array $betas = null,
    ): self {
        $self = new self;

        null !== $agent && $self['agent'] = $agent;
        null !== $budget && $self['budget'] = $budget;
        null !== $metadata && $self['metadata'] = $metadata;
        null !== $title && $self['title'] = $title;
        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * Agent configuration update. Only `tools` and `mcp_servers` are updatable mid-session. The session must not be running. Null is treated as absent.
     *
     * @param ManagedAgentsBedrockSessionAgentUpdate|ManagedAgentsBedrockSessionAgentUpdateShape|null $agent
     */
    public function withAgent(
        ManagedAgentsBedrockSessionAgentUpdate|array|null $agent
    ): self {
        $self = clone $this;
        $self['agent'] = $agent;

        return $self;
    }

    /**
     * Enforced spend ceiling for the session. Set an object to replace the budget of a session that was created with one, or `null` to remove it; omit this field to keep the budget. A budget cannot be added to a session created without one, and a removed budget cannot be re-added. You can change the budget until the session is terminated. An object fails with a 400 error if its `max_list_cost` is at or below the session's consumed list cost, or if the session has used a model that has no list price. `null` skips those two checks, and changes nothing on a session that has no budget. A change restarts the work that the budget stopped, with no new event from the client. In a session that has an `s3_mount` or `s3_object` resource, restarting the work also starts the sandbox if none is running. If the sandbox does not start, the update still succeeds. In such a session, `session.error` events report a failed mount or copy, or a `working_directory` that cannot be created, and can report other causes. If the service does not support this field, the request fails with a 400 error that names `budget`, even with `null`, and nothing is saved. A retry does not help. To make the other changes, send the request again without this field. The session's budget then stays as it was.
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
     * Changes to the metadata. Set a key to a string to add or replace it, or to null to delete it. Omit this field to keep the metadata as it is. Do not set the whole field to null. It does not clear the metadata: the service either ignores the null or fails the request with a 400 error and saves nothing. To clear the metadata, set each key to null.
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
     * Human-readable session title. Null leaves the title unchanged.
     */
    public function withTitle(?string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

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
}
