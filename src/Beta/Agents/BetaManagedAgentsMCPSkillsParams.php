<?php

declare(strict_types=1);

namespace Anthropic\Beta\Agents;

use Anthropic\Beta\Agents\BetaManagedAgentsMCPSkillsParams\Type;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * Whether the agent can read an MCP server's skills.
 *
 * @phpstan-import-type BetaManagedAgentsMCPSkillsEnabledParamsShape from \Anthropic\Beta\Agents\BetaManagedAgentsMCPSkillsEnabledParams
 * @phpstan-import-type BetaManagedAgentsMCPSkillsDisabledParamsShape from \Anthropic\Beta\Agents\BetaManagedAgentsMCPSkillsDisabledParams
 * @phpstan-import-type BetaManagedAgentsMCPSkillsDefaultConfigParamsShape from \Anthropic\Beta\Agents\BetaManagedAgentsMCPSkillsDefaultConfigParams
 *
 * @phpstan-type BetaManagedAgentsMCPSkillsParamsVariants = BetaManagedAgentsMCPSkillsEnabledParams|BetaManagedAgentsMCPSkillsDisabledParams
 * @phpstan-type BetaManagedAgentsMCPSkillsParamsShape = BetaManagedAgentsMCPSkillsParamsVariants|BetaManagedAgentsMCPSkillsEnabledParamsShape|BetaManagedAgentsMCPSkillsDisabledParamsShape
 */
final class BetaManagedAgentsMCPSkillsParams implements ConverterSource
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
            'enabled' => BetaManagedAgentsMCPSkillsEnabledParams::class,
            'disabled' => BetaManagedAgentsMCPSkillsDisabledParams::class,
        ];
    }

    /**
     * Constructs the variant whose `type` matches the given value, forwarding the remaining arguments to its own `with()`.
     *
     * @param BetaManagedAgentsMCPSkillsDefaultConfigParams|BetaManagedAgentsMCPSkillsDefaultConfigParamsShape|null $defaultConfig
     *
     * @return ($type is Type::ENABLED|'enabled' ? BetaManagedAgentsMCPSkillsEnabledParams : ($type is Type::DISABLED|'disabled' ? BetaManagedAgentsMCPSkillsDisabledParams : BetaManagedAgentsMCPSkillsEnabledParams|BetaManagedAgentsMCPSkillsDisabledParams))
     *
     * @throws \UnhandledMatchError
     */
    public static function with(
        Type|string $type,
        BetaManagedAgentsMCPSkillsDefaultConfigParams|array|null $defaultConfig = null,
    ): BetaManagedAgentsMCPSkillsEnabledParams|BetaManagedAgentsMCPSkillsDisabledParams {
        return match ($type) {
            Type::ENABLED, 'enabled' => BetaManagedAgentsMCPSkillsEnabledParams::with(
                defaultConfig: $defaultConfig
            ),
            Type::DISABLED, 'disabled' => BetaManagedAgentsMCPSkillsDisabledParams::with(),
            default => throw new \UnhandledMatchError(
                sprintf('Unhandled match case %s', var_export($type, true))
            ),
        };
    }
}
