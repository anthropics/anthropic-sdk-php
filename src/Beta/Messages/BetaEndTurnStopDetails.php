<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The model reached a natural stopping point.
 *
 * @phpstan-type BetaEndTurnStopDetailsShape = array{type: 'end_turn'}
 */
final class BetaEndTurnStopDetails implements BaseModel
{
    /** @use SdkModel<BetaEndTurnStopDetailsShape> */
    use SdkModel;

    /** @var 'end_turn' $type */
    #[Required(type: new ConstantOf('end_turn'))]
    public string $type = 'end_turn';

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
     * @param 'end_turn' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
