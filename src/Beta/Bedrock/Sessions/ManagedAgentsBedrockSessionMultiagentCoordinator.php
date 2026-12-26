<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Resolved coordinator topology with full agent definitions for each roster member.
 *
 * @phpstan-import-type ManagedAgentsBedrockSessionThreadAgentShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionThreadAgent
 *
 * @phpstan-type ManagedAgentsBedrockSessionMultiagentCoordinatorShape = array{
 *   agents: list<ManagedAgentsBedrockSessionThreadAgent|ManagedAgentsBedrockSessionThreadAgentShape>,
 *   type: 'coordinator',
 * }
 */
final class ManagedAgentsBedrockSessionMultiagentCoordinator implements BaseModel
{
    /** @use SdkModel<ManagedAgentsBedrockSessionMultiagentCoordinatorShape> */
    use SdkModel;

    /** @var 'coordinator' $type */
    #[Required(type: new ConstantOf('coordinator'))]
    public string $type = 'coordinator';

    /**
     * Full `agent` definitions the coordinator may spawn as session threads.
     *
     * @var list<ManagedAgentsBedrockSessionThreadAgent> $agents
     */
    #[Required(list: ManagedAgentsBedrockSessionThreadAgent::class)]
    public array $agents;

    /**
     * `new ManagedAgentsBedrockSessionMultiagentCoordinator()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsBedrockSessionMultiagentCoordinator::with(agents: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsBedrockSessionMultiagentCoordinator())->withAgents(...)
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
     * @param list<ManagedAgentsBedrockSessionThreadAgent|ManagedAgentsBedrockSessionThreadAgentShape> $agents
     */
    public static function with(array $agents): self
    {
        $self = new self;

        $self['agents'] = $agents;

        return $self;
    }

    /**
     * Full `agent` definitions the coordinator may spawn as session threads.
     *
     * @param list<ManagedAgentsBedrockSessionThreadAgent|ManagedAgentsBedrockSessionThreadAgentShape> $agents
     */
    public function withAgents(array $agents): self
    {
        $self = clone $this;
        $self['agents'] = $agents;

        return $self;
    }

    /**
     * @param 'coordinator' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
