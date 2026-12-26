<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Beta\Agents\BetaManagedAgentsAgentToolsetDefaultConfigParams;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Gives an agent the memory tools, through which it reads and writes the memory stores attached to its session. An entry with `type` alone enables every memory tool with `always_allow`.
 *
 * A thread is offered a memory tool only if its own agent's entry enables it and the session has a `memory_store` resource. A writing tool also needs a store attached `read_write`.
 *
 * @phpstan-import-type ManagedAgentsMemoryToolConfigParamsShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsMemoryToolConfigParams
 * @phpstan-import-type BetaManagedAgentsAgentToolsetDefaultConfigParamsShape from \Anthropic\Beta\Agents\BetaManagedAgentsAgentToolsetDefaultConfigParams
 *
 * @phpstan-type ManagedAgentsMemoryToolset20261030ParamsShape = array{
 *   type: 'memory_toolset_20261030',
 *   configs?: list<ManagedAgentsMemoryToolConfigParams|ManagedAgentsMemoryToolConfigParamsShape>|null,
 *   defaultConfig?: null|BetaManagedAgentsAgentToolsetDefaultConfigParams|BetaManagedAgentsAgentToolsetDefaultConfigParamsShape,
 * }
 */
final class ManagedAgentsMemoryToolset20261030Params implements BaseModel
{
    /** @use SdkModel<ManagedAgentsMemoryToolset20261030ParamsShape> */
    use SdkModel;

    /** @var 'memory_toolset_20261030' $type */
    #[Required(type: new ConstantOf('memory_toolset_20261030'))]
    public string $type = 'memory_toolset_20261030';

    /**
     * Per-tool configuration overrides. Null is treated as an empty array.
     *
     * @var list<ManagedAgentsMemoryToolConfigParams>|null $configs
     */
    #[Optional(
        list: ManagedAgentsMemoryToolConfigParams::class,
        nullable: true,
    )]
    public ?array $configs;

    /**
     * Default configuration applied to all tools in this set. Defaults: `enabled` true, `permission_policy` `always_allow`.
     */
    #[Optional('default_config', nullable: true)]
    public ?BetaManagedAgentsAgentToolsetDefaultConfigParams $defaultConfig;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<ManagedAgentsMemoryToolConfigParams|ManagedAgentsMemoryToolConfigParamsShape>|null $configs
     * @param BetaManagedAgentsAgentToolsetDefaultConfigParams|BetaManagedAgentsAgentToolsetDefaultConfigParamsShape|null $defaultConfig
     */
    public static function with(
        ?array $configs = null,
        BetaManagedAgentsAgentToolsetDefaultConfigParams|array|null $defaultConfig = null,
    ): self {
        $self = new self;

        null !== $configs && $self['configs'] = $configs;
        null !== $defaultConfig && $self['defaultConfig'] = $defaultConfig;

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

    /**
     * Per-tool configuration overrides. Null is treated as an empty array.
     *
     * @param list<ManagedAgentsMemoryToolConfigParams|ManagedAgentsMemoryToolConfigParamsShape>|null $configs
     */
    public function withConfigs(?array $configs): self
    {
        $self = clone $this;
        $self['configs'] = $configs;

        return $self;
    }

    /**
     * Default configuration applied to all tools in this set. Defaults: `enabled` true, `permission_policy` `always_allow`.
     *
     * @param BetaManagedAgentsAgentToolsetDefaultConfigParams|BetaManagedAgentsAgentToolsetDefaultConfigParamsShape|null $defaultConfig
     */
    public function withDefaultConfig(
        BetaManagedAgentsAgentToolsetDefaultConfigParams|array|null $defaultConfig,
    ): self {
        $self = clone $this;
        $self['defaultConfig'] = $defaultConfig;

        return $self;
    }
}
