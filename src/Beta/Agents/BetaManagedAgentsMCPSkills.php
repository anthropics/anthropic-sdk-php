<?php

declare(strict_types=1);

namespace Anthropic\Beta\Agents;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * Whether the agent can read an MCP server's skills.
 *
 * @phpstan-import-type BetaManagedAgentsMCPSkillsEnabledShape from \Anthropic\Beta\Agents\BetaManagedAgentsMCPSkillsEnabled
 * @phpstan-import-type BetaManagedAgentsMCPSkillsDisabledShape from \Anthropic\Beta\Agents\BetaManagedAgentsMCPSkillsDisabled
 *
 * @phpstan-type BetaManagedAgentsMCPSkillsVariants = BetaManagedAgentsMCPSkillsEnabled|BetaManagedAgentsMCPSkillsDisabled
 * @phpstan-type BetaManagedAgentsMCPSkillsShape = BetaManagedAgentsMCPSkillsVariants|BetaManagedAgentsMCPSkillsEnabledShape|BetaManagedAgentsMCPSkillsDisabledShape
 */
final class BetaManagedAgentsMCPSkills implements ConverterSource
{
    use SdkUnion;

    public static function discriminator(): string
    {
        return 'type';
    }

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [
            'enabled' => BetaManagedAgentsMCPSkillsEnabled::class,
            'disabled' => BetaManagedAgentsMCPSkillsDisabled::class,
        ];
    }
}
