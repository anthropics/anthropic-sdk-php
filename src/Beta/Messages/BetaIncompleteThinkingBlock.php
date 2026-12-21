<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-type BetaIncompleteThinkingBlockShape = array{
 *   thinking: string, type: 'incomplete_thinking'
 * }
 */
final class BetaIncompleteThinkingBlock implements BaseModel
{
    /** @use SdkModel<BetaIncompleteThinkingBlockShape> */
    use SdkModel;

    /** @var 'incomplete_thinking' $type */
    #[Required(type: new ConstantOf('incomplete_thinking'))]
    public string $type = 'incomplete_thinking';

    #[Required]
    public string $thinking;

    /**
     * `new BetaIncompleteThinkingBlock()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaIncompleteThinkingBlock::with(thinking: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaIncompleteThinkingBlock())->withThinking(...)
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
    public static function with(string $thinking): self
    {
        $self = new self;

        $self['thinking'] = $thinking;

        return $self;
    }

    public function withThinking(string $thinking): self
    {
        $self = clone $this;
        $self['thinking'] = $thinking;

        return $self;
    }

    /**
     * @param 'incomplete_thinking' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
