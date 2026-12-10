<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions;

use Anthropic\Beta\Agents\BetaManagedAgentsAWSRoleExecutionIdentityParams;
use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserMessageEventParams;
use Anthropic\Beta\Sessions\BetaManagedAgentsAgentParams;
use Anthropic\Beta\Sessions\BetaManagedAgentsBudgetLimit;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Creates a session. In a session that has an `s3_mount` or `s3_object` resource, `initial_events` start the sandbox, and the request does not wait for it: if the sandbox does not start, the session is still created. In such a session, `session.error` events report a failed mount or copy, or a `working_directory` that cannot be created, and can report other causes. Messages the session accepted in `initial_events` are kept if the sandbox does not start, so do not send them again. In a session with no S3 resource and no S3 skills folder, a request with `initial_events` can wait for the sandbox and fail if it does not start.
 *
 * @see Anthropic\Services\Beta\Bedrock\BedrockSessionsService::create()
 *
 * @phpstan-import-type AgentShape from \Anthropic\Beta\Bedrock\Sessions\BedrockSessionCreateParams\Agent
 * @phpstan-import-type BetaManagedAgentsBudgetLimitShape from \Anthropic\Beta\Sessions\BetaManagedAgentsBudgetLimit
 * @phpstan-import-type BetaManagedAgentsAWSRoleExecutionIdentityParamsShape from \Anthropic\Beta\Agents\BetaManagedAgentsAWSRoleExecutionIdentityParams
 * @phpstan-import-type BetaManagedAgentsBedrockUserMessageEventParamsShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserMessageEventParams
 * @phpstan-import-type ManagedAgentsBedrockSessionResourceParamsShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionResourceParams
 * @phpstan-import-type AgentVariants from \Anthropic\Beta\Bedrock\Sessions\BedrockSessionCreateParams\Agent
 * @phpstan-import-type ManagedAgentsBedrockSessionResourceParamsVariants from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionResourceParams
 *
 * @phpstan-type BedrockSessionCreateParamsShape = array{
 *   agent: AgentShape,
 *   environmentID: string,
 *   budget?: null|BetaManagedAgentsBudgetLimit|BetaManagedAgentsBudgetLimitShape,
 *   executionIdentity?: null|BetaManagedAgentsAWSRoleExecutionIdentityParams|BetaManagedAgentsAWSRoleExecutionIdentityParamsShape,
 *   initialEvents?: list<BetaManagedAgentsBedrockUserMessageEventParams|BetaManagedAgentsBedrockUserMessageEventParamsShape>|null,
 *   metadata?: array<string,string>|null,
 *   resources?: list<ManagedAgentsBedrockSessionResourceParamsShape>|null,
 *   roleARN?: string|null,
 *   title?: string|null,
 *   workingDirectory?: string|null,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class BedrockSessionCreateParams implements BaseModel
{
    /** @use SdkModel<BedrockSessionCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Agent identifier. Accepts the `agent` ID string, which pins the latest version for the session, or an `agent` object with both id and version specified.
     *
     * @var AgentVariants $agent
     */
    #[Required]
    public string|BetaManagedAgentsAgentParams|ManagedAgentsBedrockAgentWithOverridesParams $agent;

    /**
     * ARN of the sandbox where the session's built-in tools run. Up to 2048 printable ASCII characters, with no space and no `#`.
     */
    #[Required('environment_id')]
    public string $environmentID;

    /**
     * Enforced spend ceiling for the session. Omit to create an uncapped session. Every model the session can run (the agent's model and the model of each agent in its `multiagent` roster) must have a list price, or the request fails with a 400 error. If the service does not support this field, the request fails with a 400 error that says `budget` is an unknown field, and the session is not created. A retry does not help. A session created without this field has no spend ceiling, so send the request again without it only if you accept that.
     */
    #[Optional]
    public ?BetaManagedAgentsBudgetLimit $budget;

    /**
     * The IAM role that the session runs as, in your account, as an object: `{"type": "aws_role", "role_arn": "<role ARN>"}`. It is not the execution role of the sandbox that `environment_id` names. `role_arn` is the older name for this field. New code uses this field. A request with both fails with a 400 error. If the agent has a list of allowed roles, which no response shows, the role must be in that list, also when the session takes the agent's role, or the request fails with a 400 error. If that happens, use a new agent, which has no list.
     *
     * If you sign in as an IAM role, name the role here. If you leave out this field and `role_arn`, Amazon Bedrock can add a role, the session can take the agent's `execution_identity`, or the request can fail with a 400 error. To be sure of the role, name it.
     *
     * If you signed in through an identity provider (`person_actor`), you cannot name a role: a request that holds this field or `role_arn` fails. Amazon Bedrock can also refuse every agent operation, such as create agent and list agents. Leave out this field and `role_arn`, and send in `agent` only the ID of an agent that has an `execution_identity`. Only a caller that signs in as an IAM role can create that agent and give you its ID. The session runs as the agent's role. A create-session request on an agent with no role fails with a 400 error.
     */
    #[Optional('execution_identity')]
    public ?BetaManagedAgentsAWSRoleExecutionIdentityParams $executionIdentity;

    /**
     * Initial events to send to the `session` at creation, processed in order. Supports only `user.message` events. Maximum 50 events. Null is treated as absent.
     *
     * @var list<BetaManagedAgentsBedrockUserMessageEventParams>|null $initialEvents
     */
    #[Optional(
        'initial_events',
        list: BetaManagedAgentsBedrockUserMessageEventParams::class,
        nullable: true,
    )]
    public ?array $initialEvents;

    /**
     * Arbitrary key-value metadata attached to the session. Maximum 16 pairs, keys up to 64 chars, values up to 512 chars.
     *
     * @var array<string,string>|null $metadata
     */
    #[Optional(map: 'string')]
    public ?array $metadata;

    /**
     * Resources for the session's sandbox. Maximum 8 `memory_store` entries, and 20 of the other types together. Null is treated as absent.
     *
     * @var list<ManagedAgentsBedrockSessionResourceParamsVariants>|null $resources
     */
    #[Optional(
        list: ManagedAgentsBedrockSessionResourceParams::class,
        nullable: true,
    )]
    public ?array $resources;

    /**
     * IAM role the session runs as, in your account. Up to 2048 characters. This is the older name for `execution_identity`, and every rule in that field's text applies to it. A request with both fields fails with a 400 error. An empty string does not leave this field out: the request fails with a 400 error.
     */
    #[Optional('role_arn')]
    public ?string $roleARN;

    /**
     * Human-readable session title.
     */
    #[Optional(nullable: true)]
    public ?string $title;

    /**
     * Absolute path in the sandbox where the session's built-in tools start. Up to 1024 printable ASCII characters, with no ".." segment. Defaults to `/mnt/workspace`, which null and an empty string also select.
     */
    #[Optional('working_directory', nullable: true)]
    public ?string $workingDirectory;

    /**
     * This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     *
     * @var list<string|value-of<AnthropicBeta>>|null $betas
     */
    #[Optional(list: AnthropicBeta::class)]
    public ?array $betas;

    /**
     * `new BedrockSessionCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BedrockSessionCreateParams::with(agent: ..., environmentID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BedrockSessionCreateParams())->withAgent(...)->withEnvironmentID(...)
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
     * @param AgentShape $agent
     * @param BetaManagedAgentsBudgetLimit|BetaManagedAgentsBudgetLimitShape|null $budget
     * @param BetaManagedAgentsAWSRoleExecutionIdentityParams|BetaManagedAgentsAWSRoleExecutionIdentityParamsShape|null $executionIdentity
     * @param list<BetaManagedAgentsBedrockUserMessageEventParams|BetaManagedAgentsBedrockUserMessageEventParamsShape>|null $initialEvents
     * @param array<string,string>|null $metadata
     * @param list<ManagedAgentsBedrockSessionResourceParamsShape>|null $resources
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(
        string|BetaManagedAgentsAgentParams|array|ManagedAgentsBedrockAgentWithOverridesParams $agent,
        string $environmentID,
        BetaManagedAgentsBudgetLimit|array|null $budget = null,
        BetaManagedAgentsAWSRoleExecutionIdentityParams|array|null $executionIdentity = null,
        ?array $initialEvents = null,
        ?array $metadata = null,
        ?array $resources = null,
        ?string $roleARN = null,
        ?string $title = null,
        ?string $workingDirectory = null,
        ?array $betas = null,
    ): self {
        $self = new self;

        $self['agent'] = $agent;
        $self['environmentID'] = $environmentID;

        null !== $budget && $self['budget'] = $budget;
        null !== $executionIdentity && $self['executionIdentity'] = $executionIdentity;
        null !== $initialEvents && $self['initialEvents'] = $initialEvents;
        null !== $metadata && $self['metadata'] = $metadata;
        null !== $resources && $self['resources'] = $resources;
        null !== $roleARN && $self['roleARN'] = $roleARN;
        null !== $title && $self['title'] = $title;
        null !== $workingDirectory && $self['workingDirectory'] = $workingDirectory;
        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * Agent identifier. Accepts the `agent` ID string, which pins the latest version for the session, or an `agent` object with both id and version specified.
     *
     * @param AgentShape $agent
     */
    public function withAgent(
        string|BetaManagedAgentsAgentParams|array|ManagedAgentsBedrockAgentWithOverridesParams $agent,
    ): self {
        $self = clone $this;
        $self['agent'] = $agent;

        return $self;
    }

    /**
     * ARN of the sandbox where the session's built-in tools run. Up to 2048 printable ASCII characters, with no space and no `#`.
     */
    public function withEnvironmentID(string $environmentID): self
    {
        $self = clone $this;
        $self['environmentID'] = $environmentID;

        return $self;
    }

    /**
     * Enforced spend ceiling for the session. Omit to create an uncapped session. Every model the session can run (the agent's model and the model of each agent in its `multiagent` roster) must have a list price, or the request fails with a 400 error. If the service does not support this field, the request fails with a 400 error that says `budget` is an unknown field, and the session is not created. A retry does not help. A session created without this field has no spend ceiling, so send the request again without it only if you accept that.
     *
     * @param BetaManagedAgentsBudgetLimit|BetaManagedAgentsBudgetLimitShape $budget
     */
    public function withBudget(BetaManagedAgentsBudgetLimit|array $budget): self
    {
        $self = clone $this;
        $self['budget'] = $budget;

        return $self;
    }

    /**
     * The IAM role that the session runs as, in your account, as an object: `{"type": "aws_role", "role_arn": "<role ARN>"}`. It is not the execution role of the sandbox that `environment_id` names. `role_arn` is the older name for this field. New code uses this field. A request with both fails with a 400 error. If the agent has a list of allowed roles, which no response shows, the role must be in that list, also when the session takes the agent's role, or the request fails with a 400 error. If that happens, use a new agent, which has no list.
     *
     * If you sign in as an IAM role, name the role here. If you leave out this field and `role_arn`, Amazon Bedrock can add a role, the session can take the agent's `execution_identity`, or the request can fail with a 400 error. To be sure of the role, name it.
     *
     * If you signed in through an identity provider (`person_actor`), you cannot name a role: a request that holds this field or `role_arn` fails. Amazon Bedrock can also refuse every agent operation, such as create agent and list agents. Leave out this field and `role_arn`, and send in `agent` only the ID of an agent that has an `execution_identity`. Only a caller that signs in as an IAM role can create that agent and give you its ID. The session runs as the agent's role. A create-session request on an agent with no role fails with a 400 error.
     *
     * @param BetaManagedAgentsAWSRoleExecutionIdentityParams|BetaManagedAgentsAWSRoleExecutionIdentityParamsShape $executionIdentity
     */
    public function withExecutionIdentity(
        BetaManagedAgentsAWSRoleExecutionIdentityParams|array $executionIdentity
    ): self {
        $self = clone $this;
        $self['executionIdentity'] = $executionIdentity;

        return $self;
    }

    /**
     * Initial events to send to the `session` at creation, processed in order. Supports only `user.message` events. Maximum 50 events. Null is treated as absent.
     *
     * @param list<BetaManagedAgentsBedrockUserMessageEventParams|BetaManagedAgentsBedrockUserMessageEventParamsShape>|null $initialEvents
     */
    public function withInitialEvents(?array $initialEvents): self
    {
        $self = clone $this;
        $self['initialEvents'] = $initialEvents;

        return $self;
    }

    /**
     * Arbitrary key-value metadata attached to the session. Maximum 16 pairs, keys up to 64 chars, values up to 512 chars.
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
     * Resources for the session's sandbox. Maximum 8 `memory_store` entries, and 20 of the other types together. Null is treated as absent.
     *
     * @param list<ManagedAgentsBedrockSessionResourceParamsShape>|null $resources
     */
    public function withResources(?array $resources): self
    {
        $self = clone $this;
        $self['resources'] = $resources;

        return $self;
    }

    /**
     * IAM role the session runs as, in your account. Up to 2048 characters. This is the older name for `execution_identity`, and every rule in that field's text applies to it. A request with both fields fails with a 400 error. An empty string does not leave this field out: the request fails with a 400 error.
     */
    public function withRoleARN(string $roleARN): self
    {
        $self = clone $this;
        $self['roleARN'] = $roleARN;

        return $self;
    }

    /**
     * Human-readable session title.
     */
    public function withTitle(?string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }

    /**
     * Absolute path in the sandbox where the session's built-in tools start. Up to 1024 printable ASCII characters, with no ".." segment. Defaults to `/mnt/workspace`, which null and an empty string also select.
     */
    public function withWorkingDirectory(?string $workingDirectory): self
    {
        $self = clone $this;
        $self['workingDirectory'] = $workingDirectory;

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
