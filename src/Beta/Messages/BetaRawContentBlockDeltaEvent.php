<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-import-type BetaRawContentBlockDeltaShape from \Anthropic\Beta\Messages\BetaRawContentBlockDelta
 * @phpstan-import-type BetaRawContentBlockDeltaVariants from \Anthropic\Beta\Messages\BetaRawContentBlockDelta
 *
 * @phpstan-type BetaRawContentBlockDeltaEventShape = array{
 *   delta: BetaRawContentBlockDeltaShape,
 *   index: int,
 *   type: 'content_block_delta',
 *   replayed?: bool|null,
 * }
 */
final class BetaRawContentBlockDeltaEvent implements BaseModel
{
    /** @use SdkModel<BetaRawContentBlockDeltaEventShape> */
    use SdkModel;

    /** @var 'content_block_delta' $type */
    #[Required(type: new ConstantOf('content_block_delta'))]
    public string $type = 'content_block_delta';

    /** @var BetaRawContentBlockDeltaVariants $delta */
    #[Required(union: BetaRawContentBlockDelta::class)]
    public BetaTextDelta|BetaInputJSONDelta|BetaCitationsDelta|BetaThinkingDelta|BetaSignatureDelta|BetaCompactionContentBlockDelta $delta;

    #[Required]
    public int $index;

    /**
     * `true` when the response that returned the token already showed this output.
     */
    #[Optional]
    public ?bool $replayed;

    /**
     * `new BetaRawContentBlockDeltaEvent()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaRawContentBlockDeltaEvent::with(delta: ..., index: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaRawContentBlockDeltaEvent())->withDelta(...)->withIndex(...)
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
     * @param BetaRawContentBlockDeltaShape $delta
     */
    public static function with(
        BetaTextDelta|array|BetaInputJSONDelta|BetaCitationsDelta|BetaThinkingDelta|BetaSignatureDelta|BetaCompactionContentBlockDelta $delta,
        int $index,
        ?bool $replayed = null,
    ): self {
        $self = new self;

        $self['delta'] = $delta;
        $self['index'] = $index;

        null !== $replayed && $self['replayed'] = $replayed;

        return $self;
    }

    /**
     * @param BetaRawContentBlockDeltaShape $delta
     */
    public function withDelta(
        BetaTextDelta|array|BetaInputJSONDelta|BetaCitationsDelta|BetaThinkingDelta|BetaSignatureDelta|BetaCompactionContentBlockDelta $delta,
    ): self {
        $self = clone $this;
        $self['delta'] = $delta;

        return $self;
    }

    public function withIndex(int $index): self
    {
        $self = clone $this;
        $self['index'] = $index;

        return $self;
    }

    /**
     * @param 'content_block_delta' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * `true` when the response that returned the token already showed this output.
     */
    public function withReplayed(bool $replayed): self
    {
        $self = clone $this;
        $self['replayed'] = $replayed;

        return $self;
    }
}
