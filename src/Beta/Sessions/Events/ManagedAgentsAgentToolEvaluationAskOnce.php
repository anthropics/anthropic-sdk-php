<?php

declare(strict_types=1);

namespace Anthropic\Beta\Sessions\Events;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * This version of the MCP skill has no current approval in this session. The skill's permission_policy is ask_once, so evaluated_permission is "ask".
 *
 * @phpstan-type ManagedAgentsAgentToolEvaluationAskOnceShape = array{
 *   type: 'ask_once'
 * }
 */
final class ManagedAgentsAgentToolEvaluationAskOnce implements BaseModel
{
    /** @use SdkModel<ManagedAgentsAgentToolEvaluationAskOnceShape> */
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
