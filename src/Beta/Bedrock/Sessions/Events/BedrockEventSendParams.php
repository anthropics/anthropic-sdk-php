<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Sends events to the session. Unless it holds only `user.interrupt` events, the request tries to start the session's sandbox if none is running. In a session that has an `s3_mount` or `s3_object` resource, the request does not wait for the sandbox: if the sandbox does not start, the request still succeeds. In such a session, `session.error` events report a failed mount or copy, or a `working_directory` that cannot be created, and can report other causes. Messages the session accepted are kept if the sandbox does not start, so do not send them again. In a session with no S3 resource and no S3 skills folder, the request can wait for the sandbox and fail if it does not start.
 *
 * @see Anthropic\Services\Beta\Bedrock\Sessions\BedrockEventsService::send()
 *
 * @phpstan-import-type BetaManagedAgentsBedrockEventParamsShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockEventParams
 * @phpstan-import-type BetaManagedAgentsBedrockEventParamsVariants from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockEventParams
 *
 * @phpstan-type BedrockEventSendParamsShape = array{
 *   events: list<BetaManagedAgentsBedrockEventParamsShape>,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class BedrockEventSendParams implements BaseModel
{
    /** @use SdkModel<BedrockEventSendParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Events to send to the `session`, applied in order. Maximum 1000 events.
     *
     * @var list<BetaManagedAgentsBedrockEventParamsVariants> $events
     */
    #[Required(list: BetaManagedAgentsBedrockEventParams::class)]
    public array $events;

    /**
     * This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     *
     * @var list<string|value-of<AnthropicBeta>>|null $betas
     */
    #[Optional(list: AnthropicBeta::class)]
    public ?array $betas;

    /**
     * `new BedrockEventSendParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BedrockEventSendParams::with(events: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BedrockEventSendParams())->withEvents(...)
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
     * @param list<BetaManagedAgentsBedrockEventParamsShape> $events
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(array $events, ?array $betas = null): self
    {
        $self = new self;

        $self['events'] = $events;

        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * Events to send to the `session`, applied in order. Maximum 1000 events.
     *
     * @param list<BetaManagedAgentsBedrockEventParamsShape> $events
     */
    public function withEvents(array $events): self
    {
        $self = clone $this;
        $self['events'] = $events;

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
