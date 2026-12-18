<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Threads\Events;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockDeltaType;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Streams the thread's events. The result of a built-in tool call can be a `user.tool_result` event or an `agent.tool_result` event, so handle both.
 *
 * @see Anthropic\Services\Beta\Bedrock\Sessions\Threads\BedrockEventsService::streamStream()
 *
 * @phpstan-type BedrockEventStreamParamsShape = array{
 *   sessionID: string,
 *   eventDeltas?: list<ManagedAgentsBedrockDeltaType|value-of<ManagedAgentsBedrockDeltaType>>|null,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class BedrockEventStreamParams implements BaseModel
{
    /** @use SdkModel<BedrockEventStreamParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Unique identifier of the session the thread belongs to.
     */
    #[Required]
    public string $sessionID;

    /**
     * When set, this connection also receives streaming deltas (`event_start`, `event_delta`) while an event is being produced, before the event itself arrives. Deltas are best-effort; when the final event is produced it carries the complete content. A model request that ends early (an error or interrupt) produces no final event — its terminal `span.model_request_end` closes the preview. Accepts one or more event types to preview and may be repeated: `agent.message` streams `content_delta` fragments; `agent.thinking` is start-only — a signal that the agent has begun extended thinking, concluded by the `agent.thinking` event itself. Only previews of the requested event types are sent.
     *
     * @var list<value-of<ManagedAgentsBedrockDeltaType>>|null $eventDeltas
     */
    #[Optional(list: ManagedAgentsBedrockDeltaType::class)]
    public ?array $eventDeltas;

    /**
     * This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     *
     * @var list<string|value-of<AnthropicBeta>>|null $betas
     */
    #[Optional(list: AnthropicBeta::class)]
    public ?array $betas;

    /**
     * `new BedrockEventStreamParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BedrockEventStreamParams::with(sessionID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BedrockEventStreamParams())->withSessionID(...)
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
     * @param list<ManagedAgentsBedrockDeltaType|value-of<ManagedAgentsBedrockDeltaType>>|null $eventDeltas
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(
        string $sessionID,
        ?array $eventDeltas = null,
        ?array $betas = null,
    ): self {
        $self = new self;

        $self['sessionID'] = $sessionID;

        null !== $eventDeltas && $self['eventDeltas'] = $eventDeltas;
        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * Unique identifier of the session the thread belongs to.
     */
    public function withSessionID(string $sessionID): self
    {
        $self = clone $this;
        $self['sessionID'] = $sessionID;

        return $self;
    }

    /**
     * When set, this connection also receives streaming deltas (`event_start`, `event_delta`) while an event is being produced, before the event itself arrives. Deltas are best-effort; when the final event is produced it carries the complete content. A model request that ends early (an error or interrupt) produces no final event — its terminal `span.model_request_end` closes the preview. Accepts one or more event types to preview and may be repeated: `agent.message` streams `content_delta` fragments; `agent.thinking` is start-only — a signal that the agent has begun extended thinking, concluded by the `agent.thinking` event itself. Only previews of the requested event types are sent.
     *
     * @param list<ManagedAgentsBedrockDeltaType|value-of<ManagedAgentsBedrockDeltaType>> $eventDeltas
     */
    public function withEventDeltas(array $eventDeltas): self
    {
        $self = clone $this;
        $self['eventDeltas'] = $eventDeltas;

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
