<?php

declare(strict_types=1);

namespace Anthropic\Beta\Sessions\Events;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The client denied the agent's request to read the MCP skill.
 *
 * @phpstan-type ManagedAgentsMCPSkillDecisionDenyShape = array{
 *   message: string|null, type: 'deny'
 * }
 */
final class ManagedAgentsMCPSkillDecisionDeny implements BaseModel
{
    /** @use SdkModel<ManagedAgentsMCPSkillDecisionDenyShape> */
    use SdkModel;

    /** @var 'deny' $type */
    #[Required(type: new ConstantOf('deny'))]
    public string $type = 'deny';

    /**
     * Why the read was denied. Null if no message was sent.
     */
    #[Required]
    public ?string $message;

    /**
     * `new ManagedAgentsMCPSkillDecisionDeny()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsMCPSkillDecisionDeny::with(message: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsMCPSkillDecisionDeny())->withMessage(...)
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
    public static function with(?string $message): self
    {
        $self = new self;

        $self['message'] = $message;

        return $self;
    }

    /**
     * Why the read was denied. Null if no message was sent.
     */
    public function withMessage(?string $message): self
    {
        $self = clone $this;
        $self['message'] = $message;

        return $self;
    }

    /**
     * @param 'deny' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
