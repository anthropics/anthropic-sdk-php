<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The model wrote a stop sequence.
 *
 * @phpstan-type BetaStopSequenceStopDetailsShape = array{type: 'stop_sequence'}
 */
final class BetaStopSequenceStopDetails implements BaseModel
{
    /** @use SdkModel<BetaStopSequenceStopDetailsShape> */
    use SdkModel;

    /** @var 'stop_sequence' $type */
    #[Required(type: new ConstantOf('stop_sequence'))]
    public string $type = 'stop_sequence';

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
     * @param 'stop_sequence' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
