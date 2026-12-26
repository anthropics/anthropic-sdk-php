<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The person left without choosing. The tool call ends with an error result.
 *
 * @phpstan-type BetaManagedAgentsBedrockMCPElicitationCancelShape = array{
 *   type: 'cancel'
 * }
 */
final class BetaManagedAgentsBedrockMCPElicitationCancel implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsBedrockMCPElicitationCancelShape> */
    use SdkModel;

    /** @var 'cancel' $type */
    #[Required(type: new ConstantOf('cancel'))]
    public string $type = 'cancel';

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
     * @param 'cancel' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
