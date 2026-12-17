<?php

declare(strict_types=1);

namespace Anthropic\Beta\Agents;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The agent asks for confirmation once for each version of a skill in a session.
 *
 * @phpstan-type BetaManagedAgentsAskOncePolicyShape = array{type: 'ask_once'}
 */
final class BetaManagedAgentsAskOncePolicy implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsAskOncePolicyShape> */
    use SdkModel;

    /** @var 'ask_once' $type */
    #[Required(type: new ConstantOf('ask_once'))]
    public string $type = 'ask_once';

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
     * @param 'ask_once' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
