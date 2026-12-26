<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The person said no. The tool call ends with an error result.
 *
 * @phpstan-type BetaManagedAgentsBedrockMCPElicitationDeclineShape = array{
 *   type: 'decline'
 * }
 */
final class BetaManagedAgentsBedrockMCPElicitationDecline implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsBedrockMCPElicitationDeclineShape> */
    use SdkModel;

    /** @var 'decline' $type */
    #[Required(type: new ConstantOf('decline'))]
    public string $type = 'decline';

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
     * @param 'decline' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
