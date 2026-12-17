<?php

declare(strict_types=1);

namespace Anthropic\Beta\Sessions\Events;

use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Denies the read. The agent receives an error result instead.
 *
 * @phpstan-type ManagedAgentsMCPSkillDecisionDenyParamsShape = array{
 *   type: 'deny', message?: string|null
 * }
 */
final class ManagedAgentsMCPSkillDecisionDenyParams implements BaseModel
{
    /** @use SdkModel<ManagedAgentsMCPSkillDecisionDenyParamsShape> */
    use SdkModel;

    /** @var 'deny' $type */
    #[Required(type: new ConstantOf('deny'))]
    public string $type = 'deny';

    /**
     * Optional text that tells the agent why the read was denied. Maximum 10,000 characters.
     */
    #[Optional(nullable: true)]
    public ?string $message;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(?string $message = null): self
    {
        $self = new self;

        null !== $message && $self['message'] = $message;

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

    /**
     * Optional text that tells the agent why the read was denied. Maximum 10,000 characters.
     */
    public function withMessage(?string $message): self
    {
        $self = clone $this;
        $self['message'] = $message;

        return $self;
    }
}
