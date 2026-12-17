<?php

declare(strict_types=1);

namespace Anthropic\Beta\Agents;

use Anthropic\Beta\Agents\BetaManagedAgentsMCPSkillPermissionPolicy\Type;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * Permission policy for reading a skill from an MCP server.
 *
 * @phpstan-import-type BetaManagedAgentsAlwaysAllowPolicyShape from \Anthropic\Beta\Agents\BetaManagedAgentsAlwaysAllowPolicy
 * @phpstan-import-type BetaManagedAgentsAskOncePolicyShape from \Anthropic\Beta\Agents\BetaManagedAgentsAskOncePolicy
 * @phpstan-import-type BetaManagedAgentsAutoPolicyShape from \Anthropic\Beta\Agents\BetaManagedAgentsAutoPolicy
 *
 * @phpstan-type BetaManagedAgentsMCPSkillPermissionPolicyVariants = BetaManagedAgentsAlwaysAllowPolicy|BetaManagedAgentsAskOncePolicy|BetaManagedAgentsAutoPolicy
 * @phpstan-type BetaManagedAgentsMCPSkillPermissionPolicyShape = BetaManagedAgentsMCPSkillPermissionPolicyVariants|BetaManagedAgentsAlwaysAllowPolicyShape|BetaManagedAgentsAskOncePolicyShape|BetaManagedAgentsAutoPolicyShape
 */
final class BetaManagedAgentsMCPSkillPermissionPolicy implements ConverterSource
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
            'always_allow' => BetaManagedAgentsAlwaysAllowPolicy::class,
            'ask_once' => BetaManagedAgentsAskOncePolicy::class,
            'auto' => BetaManagedAgentsAutoPolicy::class,
        ];
    }

    /**
     * Constructs the variant whose `type` matches the given value, forwarding the remaining arguments to its own `with()`.
     *
     * @return ($type is Type::ALWAYS_ALLOW|'always_allow' ? BetaManagedAgentsAlwaysAllowPolicy : ($type is Type::ASK_ONCE|'ask_once' ? BetaManagedAgentsAskOncePolicy : ($type is Type::AUTO|'auto' ? BetaManagedAgentsAutoPolicy : BetaManagedAgentsAlwaysAllowPolicy|BetaManagedAgentsAskOncePolicy|BetaManagedAgentsAutoPolicy)))
     *
     * @throws \UnhandledMatchError
     */
    public static function with(
        Type|string $type
    ): BetaManagedAgentsAlwaysAllowPolicy|BetaManagedAgentsAskOncePolicy|BetaManagedAgentsAutoPolicy {
        return match ($type) {
            Type::ALWAYS_ALLOW, 'always_allow' => BetaManagedAgentsAlwaysAllowPolicy::with(),
            Type::ASK_ONCE, 'ask_once' => BetaManagedAgentsAskOncePolicy::with(),
            Type::AUTO, 'auto' => BetaManagedAgentsAutoPolicy::with(),
            default => throw new \UnhandledMatchError(
                sprintf('Unhandled match case %s', var_export($type, true))
            ),
        };
    }
}
