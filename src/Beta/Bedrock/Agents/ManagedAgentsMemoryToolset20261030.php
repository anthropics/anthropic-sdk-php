<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Beta\Agents\BetaManagedAgentsAgentToolsetDefaultConfig;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The memory toolset of an agent, with every default filled in.
 *
 * @phpstan-import-type ManagedAgentsMemoryToolConfigShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsMemoryToolConfig
 * @phpstan-import-type BetaManagedAgentsAgentToolsetDefaultConfigShape from \Anthropic\Beta\Agents\BetaManagedAgentsAgentToolsetDefaultConfig
 *
 * @phpstan-type ManagedAgentsMemoryToolset20261030Shape = array{
 *   configs: list<ManagedAgentsMemoryToolConfig|ManagedAgentsMemoryToolConfigShape>,
 *   defaultConfig: BetaManagedAgentsAgentToolsetDefaultConfig|BetaManagedAgentsAgentToolsetDefaultConfigShape,
 *   type: 'memory_toolset_20261030',
 * }
 */
final class ManagedAgentsMemoryToolset20261030 implements BaseModel
{
    /** @use SdkModel<ManagedAgentsMemoryToolset20261030Shape> */
    use SdkModel;

    /** @var 'memory_toolset_20261030' $type */
    #[Required(type: new ConstantOf('memory_toolset_20261030'))]
    public string $type = 'memory_toolset_20261030';

    /**
     * The entries the request sent, in its order. Empty if it sent none.
     *
     * @var list<ManagedAgentsMemoryToolConfig> $configs
     */
    #[Required(list: ManagedAgentsMemoryToolConfig::class)]
    public array $configs;

    /**
     * Resolved default configuration for agent tools.
     */
    #[Required('default_config')]
    public BetaManagedAgentsAgentToolsetDefaultConfig $defaultConfig;

    /**
     * `new ManagedAgentsMemoryToolset20261030()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsMemoryToolset20261030::with(configs: ..., defaultConfig: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsMemoryToolset20261030())
     *   ->withConfigs(...)
     *   ->withDefaultConfig(...)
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
     * @param list<ManagedAgentsMemoryToolConfig|ManagedAgentsMemoryToolConfigShape> $configs
     * @param BetaManagedAgentsAgentToolsetDefaultConfig|BetaManagedAgentsAgentToolsetDefaultConfigShape $defaultConfig
     */
    public static function with(
        array $configs,
        BetaManagedAgentsAgentToolsetDefaultConfig|array $defaultConfig,
    ): self {
        $self = new self;

        $self['configs'] = $configs;
        $self['defaultConfig'] = $defaultConfig;

        return $self;
    }

    /**
     * The entries the request sent, in its order. Empty if it sent none.
     *
     * @param list<ManagedAgentsMemoryToolConfig|ManagedAgentsMemoryToolConfigShape> $configs
     */
    public function withConfigs(array $configs): self
    {
        $self = clone $this;
        $self['configs'] = $configs;

        return $self;
    }

    /**
     * Resolved default configuration for agent tools.
     *
     * @param BetaManagedAgentsAgentToolsetDefaultConfig|BetaManagedAgentsAgentToolsetDefaultConfigShape $defaultConfig
     */
    public function withDefaultConfig(
        BetaManagedAgentsAgentToolsetDefaultConfig|array $defaultConfig
    ): self {
        $self = clone $this;
        $self['defaultConfig'] = $defaultConfig;

        return $self;
    }

    /**
     * @param 'memory_toolset_20261030' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
