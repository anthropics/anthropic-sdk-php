<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Beta\Agents\BetaManagedAgentsAgentReference;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Resolved coordinator topology with a concrete agent roster.
 *
 * @phpstan-import-type BetaManagedAgentsAgentReferenceShape from \Anthropic\Beta\Agents\BetaManagedAgentsAgentReference
 *
 * @phpstan-type ManagedAgentsBedrockMultiagentCoordinatorShape = array{
 *   agents: list<BetaManagedAgentsAgentReference|BetaManagedAgentsAgentReferenceShape>,
 *   type: 'coordinator',
 * }
 */
final class ManagedAgentsBedrockMultiagentCoordinator implements BaseModel
{
    /** @use SdkModel<ManagedAgentsBedrockMultiagentCoordinatorShape> */
    use SdkModel;

    /** @var 'coordinator' $type */
    #[Required(type: new ConstantOf('coordinator'))]
    public string $type = 'coordinator';

    /**
     * Agents the coordinator may spawn as session threads, each resolved to a specific version.
     *
     * @var list<BetaManagedAgentsAgentReference> $agents
     */
    #[Required(list: BetaManagedAgentsAgentReference::class)]
    public array $agents;

    /**
     * `new ManagedAgentsBedrockMultiagentCoordinator()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsBedrockMultiagentCoordinator::with(agents: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsBedrockMultiagentCoordinator())->withAgents(...)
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
     * @param list<BetaManagedAgentsAgentReference|BetaManagedAgentsAgentReferenceShape> $agents
     */
    public static function with(array $agents): self
    {
        $self = new self;

        $self['agents'] = $agents;

        return $self;
    }

    /**
     * Agents the coordinator may spawn as session threads, each resolved to a specific version.
     *
     * @param list<BetaManagedAgentsAgentReference|BetaManagedAgentsAgentReferenceShape> $agents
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
