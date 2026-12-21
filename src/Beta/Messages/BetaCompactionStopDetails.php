<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The server compacted the conversation.
 *
 * @phpstan-type BetaCompactionStopDetailsShape = array{type: 'compaction'}
 */
final class BetaCompactionStopDetails implements BaseModel
{
    /** @use SdkModel<BetaCompactionStopDetailsShape> */
    use SdkModel;

    /** @var 'compaction' $type */
    #[Required(type: new ConstantOf('compaction'))]
    public string $type = 'compaction';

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
     * @param 'compaction' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
