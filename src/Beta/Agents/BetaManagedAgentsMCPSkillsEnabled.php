<?php

declare(strict_types=1);

namespace Anthropic\Beta\Agents;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The agent can read this server's skills.
 *
 * @phpstan-import-type BetaManagedAgentsMCPSkillsDefaultConfigShape from \Anthropic\Beta\Agents\BetaManagedAgentsMCPSkillsDefaultConfig
 *
 * @phpstan-type BetaManagedAgentsMCPSkillsEnabledShape = array{
 *   defaultConfig: BetaManagedAgentsMCPSkillsDefaultConfig|BetaManagedAgentsMCPSkillsDefaultConfigShape,
 *   type: 'enabled',
 * }
 */
final class BetaManagedAgentsMCPSkillsEnabled implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsMCPSkillsEnabledShape> */
    use SdkModel;

    /** @var 'enabled' $type */
    #[Required(type: new ConstantOf('enabled'))]
    public string $type = 'enabled';

    /**
     * Default configuration for all skills from this server.
     */
    #[Required('default_config')]
    public BetaManagedAgentsMCPSkillsDefaultConfig $defaultConfig;

    /**
     * `new BetaManagedAgentsMCPSkillsEnabled()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaManagedAgentsMCPSkillsEnabled::with(defaultConfig: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaManagedAgentsMCPSkillsEnabled())->withDefaultConfig(...)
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
     * @param BetaManagedAgentsMCPSkillsDefaultConfig|BetaManagedAgentsMCPSkillsDefaultConfigShape $defaultConfig
     */
    public static function with(
        BetaManagedAgentsMCPSkillsDefaultConfig|array $defaultConfig
    ): self {
        $self = new self;

        $self['defaultConfig'] = $defaultConfig;

        return $self;
    }

    /**
     * Default configuration for all skills from this server.
     *
     * @param BetaManagedAgentsMCPSkillsDefaultConfig|BetaManagedAgentsMCPSkillsDefaultConfigShape $defaultConfig
     */
    public function withDefaultConfig(
        BetaManagedAgentsMCPSkillsDefaultConfig|array $defaultConfig
    ): self {
        $self = clone $this;
        $self['defaultConfig'] = $defaultConfig;

        return $self;
    }

    /**
     * @param 'enabled' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
