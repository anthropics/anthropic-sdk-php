<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-type BetaRawContentBlockStopEventShape = array{
 *   index: int, type: 'content_block_stop', incomplete?: bool|null
 * }
 */
final class BetaRawContentBlockStopEvent implements BaseModel
{
    /** @use SdkModel<BetaRawContentBlockStopEventShape> */
    use SdkModel;

    /** @var 'content_block_stop' $type */
    #[Required(type: new ConstantOf('content_block_stop'))]
    public string $type = 'content_block_stop';

    #[Required]
    public int $index;

    /**
     * `true` when the block is left out of `content`, because the response stopped or a fallback model took over before the block was complete. A `fallback` block that follows has the same `index`. Do not run an incomplete `tool_use` block, or parse the input of an incomplete `tool_use`, `server_tool_use` or `mcp_tool_use` block. `false` when the block is in `content`.
     */
    #[Optional]
    public ?bool $incomplete;

    /**
     * `new BetaRawContentBlockStopEvent()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaRawContentBlockStopEvent::with(index: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaRawContentBlockStopEvent())->withIndex(...)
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
     */
    public static function with(int $index, ?bool $incomplete = null): self
    {
        $self = new self;

        $self['index'] = $index;

        null !== $incomplete && $self['incomplete'] = $incomplete;

        return $self;
    }

    public function withIndex(int $index): self
    {
        $self = clone $this;
        $self['index'] = $index;

        return $self;
    }

    /**
     * @param 'content_block_stop' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * `true` when the block is left out of `content`, because the response stopped or a fallback model took over before the block was complete. A `fallback` block that follows has the same `index`. Do not run an incomplete `tool_use` block, or parse the input of an incomplete `tool_use`, `server_tool_use` or `mcp_tool_use` block. `false` when the block is in `content`.
     */
    public function withIncomplete(bool $incomplete): self
    {
        $self = clone $this;
        $self['incomplete'] = $incomplete;

        return $self;
    }
}
