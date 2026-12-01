<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Events that were successfully sent to the session.
 *
 * @phpstan-import-type BetaManagedAgentsBedrockInputEventShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockInputEvent
 * @phpstan-import-type BetaManagedAgentsBedrockInputEventVariants from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockInputEvent
 *
 * @phpstan-type BetaManagedAgentsSendBedrockSessionEventsShape = array{
 *   data: list<BetaManagedAgentsBedrockInputEventShape>
 * }
 */
final class BetaManagedAgentsSendBedrockSessionEvents implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsSendBedrockSessionEventsShape> */
    use SdkModel;

    /**
     * Sent events
     *
     * @var list<BetaManagedAgentsBedrockInputEventVariants> $data
     */
    #[Required(list: BetaManagedAgentsBedrockInputEvent::class)]
    public array $data;

    /**
     * `new BetaManagedAgentsSendBedrockSessionEvents()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaManagedAgentsSendBedrockSessionEvents::with(data: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaManagedAgentsSendBedrockSessionEvents())->withData(...)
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
     * @param list<BetaManagedAgentsBedrockInputEventShape> $data
     */
    public static function with(array $data): self
    {
        $self = new self;

        $self['data'] = $data;

        return $self;
    }

    /**
     * Sent events
     *
     * @param list<BetaManagedAgentsBedrockInputEventShape> $data
     */
    public function withData(array $data): self
    {
        $self = clone $this;
        $self['data'] = $data;

        return $self;
    }
}
