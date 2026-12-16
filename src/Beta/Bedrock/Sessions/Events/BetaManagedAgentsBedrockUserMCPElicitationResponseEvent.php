<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsIAMUserActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsPersonActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsRoleActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsRootUserActor;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * An answer to an `agent.mcp_elicitation`, as the service returns it. The event list holds only the answer that the service applied. The response to your send-events request holds this event for every answer, even for an answer that the service did not apply.
 *
 * @phpstan-import-type BetaManagedAgentsBedrockMCPElicitationResponseShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockMCPElicitationResponse
 * @phpstan-import-type ManagedAgentsCallerIdentityShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity
 * @phpstan-import-type BetaManagedAgentsBedrockMCPElicitationResponseVariants from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockMCPElicitationResponse
 * @phpstan-import-type ManagedAgentsCallerIdentityVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsCallerIdentity
 *
 * @phpstan-type BetaManagedAgentsBedrockUserMCPElicitationResponseEventShape = array{
 *   id: string,
 *   mcpElicitationID: string,
 *   processedAt: \DateTimeInterface|null,
 *   response: BetaManagedAgentsBedrockMCPElicitationResponseShape,
 *   sentBy: ManagedAgentsCallerIdentityShape|null,
 *   sessionThreadID: string|null,
 *   type: 'user.mcp_elicitation_response',
 * }
 */
final class BetaManagedAgentsBedrockUserMCPElicitationResponseEvent implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsBedrockUserMCPElicitationResponseEventShape> */
    use SdkModel;

    /** @var 'user.mcp_elicitation_response' $type */
    #[Required(type: new ConstantOf('user.mcp_elicitation_response'))]
    public string $type = 'user.mcp_elicitation_response';

    /**
     * Unique identifier for this event.
     */
    #[Required]
    public string $id;

    /**
     * The id of the `agent.mcp_elicitation` event that this answers.
     */
    #[Required('mcp_elicitation_id')]
    public string $mcpElicitationID;

    /**
     * Timestamp when the service applied the answer. Null until then, so it is always null in the response to your send-events request.
     */
    #[Required('processed_at')]
    public ?\DateTimeInterface $processedAt;

    /**
     * The answer. More types can be added: if you read a type that you do not recognize, treat the elicitation as answered.
     *
     * @var BetaManagedAgentsBedrockMCPElicitationResponseVariants $response
     */
    #[Required(union: BetaManagedAgentsBedrockMCPElicitationResponse::class)]
    public BetaManagedAgentsBedrockMCPElicitationAccept|BetaManagedAgentsBedrockMCPElicitationDecline|BetaManagedAgentsBedrockMCPElicitationCancel $response;

    /**
     * The caller that sent this event. Null when no sender was recorded.
     *
     * @var ManagedAgentsCallerIdentityVariants|null $sentBy
     */
    #[Required('sent_by', union: ManagedAgentsCallerIdentity::class)]
    public ManagedAgentsPersonActor|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $sentBy;

    /**
     * The id of the child thread that waited. Null if the primary thread made the call. It can also be null in the response to your send-events request, for an answer that the service did not apply. This event is in the primary thread's stream.
     */
    #[Required('session_thread_id')]
    public ?string $sessionThreadID;

    /**
     * `new BetaManagedAgentsBedrockUserMCPElicitationResponseEvent()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaManagedAgentsBedrockUserMCPElicitationResponseEvent::with(
     *   id: ...,
     *   mcpElicitationID: ...,
     *   processedAt: ...,
     *   response: ...,
     *   sentBy: ...,
     *   sessionThreadID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaManagedAgentsBedrockUserMCPElicitationResponseEvent())
     *   ->withID(...)
     *   ->withMCPElicitationID(...)
     *   ->withProcessedAt(...)
     *   ->withResponse(...)
     *   ->withSentBy(...)
     *   ->withSessionThreadID(...)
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
     * @param BetaManagedAgentsBedrockMCPElicitationResponseShape $response
     * @param ManagedAgentsCallerIdentityShape|null $sentBy
     */
    public static function with(
        string $id,
        string $mcpElicitationID,
        ?\DateTimeInterface $processedAt,
        BetaManagedAgentsBedrockMCPElicitationAccept|array|BetaManagedAgentsBedrockMCPElicitationDecline|BetaManagedAgentsBedrockMCPElicitationCancel $response,
        ManagedAgentsPersonActor|array|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor|null $sentBy,
        ?string $sessionThreadID,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['mcpElicitationID'] = $mcpElicitationID;
        $self['processedAt'] = $processedAt;
        $self['response'] = $response;
        $self['sentBy'] = $sentBy;
        $self['sessionThreadID'] = $sessionThreadID;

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
     * The id of the `agent.mcp_elicitation` event that this answers.
     */
    public function withMCPElicitationID(string $mcpElicitationID): self
    {
        $self = clone $this;
        $self['mcpElicitationID'] = $mcpElicitationID;

        return $self;
    }

    /**
     * Timestamp when the service applied the answer. Null until then, so it is always null in the response to your send-events request.
     */
    public function withProcessedAt(?\DateTimeInterface $processedAt): self
    {
        $self = clone $this;
        $self['processedAt'] = $processedAt;

        return $self;
    }

    /**
     * The answer. More types can be added: if you read a type that you do not recognize, treat the elicitation as answered.
     *
     * @param BetaManagedAgentsBedrockMCPElicitationResponseShape $response
     */
    public function withResponse(
        BetaManagedAgentsBedrockMCPElicitationAccept|array|BetaManagedAgentsBedrockMCPElicitationDecline|BetaManagedAgentsBedrockMCPElicitationCancel $response,
    ): self {
        $self = clone $this;
        $self['response'] = $response;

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
     * The id of the child thread that waited. Null if the primary thread made the call. It can also be null in the response to your send-events request, for an answer that the service did not apply. This event is in the primary thread's stream.
     */
    public function withSessionThreadID(?string $sessionThreadID): self
    {
        $self = clone $this;
        $self['sessionThreadID'] = $sessionThreadID;

        return $self;
    }

    /**
     * @param 'user.mcp_elicitation_response' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
