<?php

declare(strict_types=1);

namespace Anthropic\Beta\Sessions\Events;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The client already approved this version of the MCP skill in this session. The agent can read the skill, and evaluated_permission is "allow".
 *
 * @phpstan-type ManagedAgentsAgentToolEvaluationPreviouslyConfirmedShape = array{
 *   confirmationID: string, type: 'previously_confirmed'
 * }
 */
final class ManagedAgentsAgentToolEvaluationPreviouslyConfirmed implements BaseModel
{
    /** @use SdkModel<ManagedAgentsAgentToolEvaluationPreviouslyConfirmedShape> */
    use SdkModel;

    /** @var 'previously_confirmed' $type */
    #[Required(type: new ConstantOf('previously_confirmed'))]
    public string $type = 'previously_confirmed';

    /**
     * The id of the `user.mcp_skill_confirmation` event that gave the approval.
     */
    #[Required('confirmation_id')]
    public string $confirmationID;

    /**
     * `new ManagedAgentsAgentToolEvaluationPreviouslyConfirmed()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsAgentToolEvaluationPreviouslyConfirmed::with(confirmationID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsAgentToolEvaluationPreviouslyConfirmed())
     *   ->withConfirmationID(...)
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
    public static function with(string $confirmationID): self
    {
        $self = new self;

        $self['confirmationID'] = $confirmationID;

        return $self;
    }

    /**
     * The id of the `user.mcp_skill_confirmation` event that gave the approval.
     */
    public function withConfirmationID(string $confirmationID): self
    {
        $self = clone $this;
        $self['confirmationID'] = $confirmationID;

        return $self;
    }

    /**
     * @param 'previously_confirmed' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
