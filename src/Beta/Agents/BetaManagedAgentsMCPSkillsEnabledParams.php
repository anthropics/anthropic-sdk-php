<?php

declare(strict_types=1);

namespace Anthropic\Beta\Agents;

use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The agent can read this server's skills.
 *
 * @phpstan-import-type BetaManagedAgentsMCPSkillsDefaultConfigParamsShape from \Anthropic\Beta\Agents\BetaManagedAgentsMCPSkillsDefaultConfigParams
 *
 * @phpstan-type BetaManagedAgentsMCPSkillsEnabledParamsShape = array{
 *   type: 'enabled',
 *   defaultConfig?: null|BetaManagedAgentsMCPSkillsDefaultConfigParams|BetaManagedAgentsMCPSkillsDefaultConfigParamsShape,
 * }
 */
final class BetaManagedAgentsMCPSkillsEnabledParams implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsMCPSkillsEnabledParamsShape> */
    use SdkModel;

    /** @var 'enabled' $type */
    #[Required(type: new ConstantOf('enabled'))]
    public string $type = 'enabled';

    /**
     * Default configuration for all skills from this server.
     */
    #[Optional('default_config', nullable: true)]
    public ?BetaManagedAgentsMCPSkillsDefaultConfigParams $defaultConfig;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param BetaManagedAgentsMCPSkillsDefaultConfigParams|BetaManagedAgentsMCPSkillsDefaultConfigParamsShape|null $defaultConfig
     */
    public static function with(
        BetaManagedAgentsMCPSkillsDefaultConfigParams|array|null $defaultConfig = null,
    ): self {
        $self = new self;

        null !== $defaultConfig && $self['defaultConfig'] = $defaultConfig;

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

    /**
     * Default configuration for all skills from this server.
     *
     * @param BetaManagedAgentsMCPSkillsDefaultConfigParams|BetaManagedAgentsMCPSkillsDefaultConfigParamsShape|null $defaultConfig
     */
    public function withDefaultConfig(
        BetaManagedAgentsMCPSkillsDefaultConfigParams|array|null $defaultConfig
    ): self {
        $self = clone $this;
        $self['defaultConfig'] = $defaultConfig;

        return $self;
    }
}
