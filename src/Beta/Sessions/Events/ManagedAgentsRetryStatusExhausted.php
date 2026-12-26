<?php

declare(strict_types=1);

namespace Anthropic\Beta\Sessions\Events;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * This turn is dead and the session returns to idle. Client may send a new prompt. User messages that the agent has not yet read stay queued for a later turn. If the session has `async_tools` enabled, it can stay `running` with no time limit. The client can send a new prompt before it goes idle, which can end open tool calls. It can also go idle with `requires_action` if a tool call still waits on the client.
 *
 * @phpstan-type ManagedAgentsRetryStatusExhaustedShape = array{type: 'exhausted'}
 */
final class ManagedAgentsRetryStatusExhausted implements BaseModel
{
    /** @use SdkModel<ManagedAgentsRetryStatusExhaustedShape> */
    use SdkModel;

    /** @var 'exhausted' $type */
    #[Required(type: new ConstantOf('exhausted'))]
    public string $type = 'exhausted';

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(): self
    {
        return new self;
    }

    /**
     * @param 'exhausted' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
