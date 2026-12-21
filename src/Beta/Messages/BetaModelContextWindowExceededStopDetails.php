<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The turn filled the model's context window.
 *
 * @phpstan-type BetaModelContextWindowExceededStopDetailsShape = array{
 *   type: 'model_context_window_exceeded'
 * }
 */
final class BetaModelContextWindowExceededStopDetails implements BaseModel
{
    /** @use SdkModel<BetaModelContextWindowExceededStopDetailsShape> */
    use SdkModel;

    /** @var 'model_context_window_exceeded' $type */
    #[Required(type: new ConstantOf('model_context_window_exceeded'))]
    public string $type = 'model_context_window_exceeded';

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
     * @param 'model_context_window_exceeded' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
