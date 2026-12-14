<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-type BetaThinkingDeltaShape = array{
 *   estimatedTokens: int|null, thinking: string, type: 'thinking_delta'
 * }
 */
final class BetaThinkingDelta implements BaseModel
{
    /** @use SdkModel<BetaThinkingDeltaShape> */
    use SdkModel;

    /** @var 'thinking_delta' $type */
    #[Required(type: new ConstantOf('thinking_delta'))]
    public string $type = 'thinking_delta';

    /**
     * Estimated number of thinking tokens generated since the previous count in this response. Sum the values across the response's `thinking_delta` events for a progress indicator. Present whenever the `thinking-token-count-2026-05-13` beta is set; `null` unless thinking text is being withheld (for example, when `thinking.display` is `"omitted"`) and a count is due. Each count is a non-negative multiple of a fixed quantum and the cadence is rate-limited, so this is a deliberately lossy display hint, not a billable count; `usage.output_tokens` remains authoritative.
     */
    #[Required('estimated_tokens')]
    public ?int $estimatedTokens;

    /**
     * The incremental `thinking` text for this content block. Concatenate the `thinking` values of successive `thinking_delta` events to assemble the block's full `thinking` value.
     */
    #[Required]
    public string $thinking;

    /**
     * `new BetaThinkingDelta()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaThinkingDelta::with(estimatedTokens: ..., thinking: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaThinkingDelta())->withEstimatedTokens(...)->withThinking(...)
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
    public static function with(?int $estimatedTokens, string $thinking): self
    {
        $self = new self;

        $self['estimatedTokens'] = $estimatedTokens;
        $self['thinking'] = $thinking;

        return $self;
    }

    /**
     * Estimated number of thinking tokens generated since the previous count in this response. Sum the values across the response's `thinking_delta` events for a progress indicator. Present whenever the `thinking-token-count-2026-05-13` beta is set; `null` unless thinking text is being withheld (for example, when `thinking.display` is `"omitted"`) and a count is due. Each count is a non-negative multiple of a fixed quantum and the cadence is rate-limited, so this is a deliberately lossy display hint, not a billable count; `usage.output_tokens` remains authoritative.
     */
    public function withEstimatedTokens(?int $estimatedTokens): self
    {
        $self = clone $this;
        $self['estimatedTokens'] = $estimatedTokens;

        return $self;
    }

    /**
     * The incremental `thinking` text for this content block. Concatenate the `thinking` values of successive `thinking_delta` events to assemble the block's full `thinking` value.
     */
    public function withThinking(string $thinking): self
    {
        $self = clone $this;
        $self['thinking'] = $thinking;

        return $self;
    }

    /**
     * @param 'thinking_delta' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
