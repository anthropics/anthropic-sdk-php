<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions;

use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Cumulative token usage for a `session` in the list of sessions on Amazon Bedrock: the input and output token counts only. Retrieve the session to read the other counts.
 *
 * @phpstan-type ManagedAgentsBedrockSessionListItemUsageShape = array{
 *   inputTokens?: int|null, outputTokens?: int|null
 * }
 */
final class ManagedAgentsBedrockSessionListItemUsage implements BaseModel
{
    /** @use SdkModel<ManagedAgentsBedrockSessionListItemUsageShape> */
    use SdkModel;

    /**
     * Total input tokens consumed across all turns.
     */
    #[Optional('input_tokens')]
    public ?int $inputTokens;

    /**
     * Total output tokens generated across all turns.
     */
    #[Optional('output_tokens')]
    public ?int $outputTokens;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(
        ?int $inputTokens = null,
        ?int $outputTokens = null,
    ): self {
        $self = new self;

        null !== $inputTokens && $self['inputTokens'] = $inputTokens;
        null !== $outputTokens && $self['outputTokens'] = $outputTokens;

        return $self;
    }

    /**
     * Total input tokens consumed across all turns.
     */
    public function withInputTokens(int $inputTokens): self
    {
        $self = clone $this;
        $self['inputTokens'] = $inputTokens;

        return $self;
    }

    /**
     * Total output tokens generated across all turns.
     */
    public function withOutputTokens(int $outputTokens): self
    {
        $self = clone $this;
        $self['outputTokens'] = $outputTokens;

        return $self;
    }
}
