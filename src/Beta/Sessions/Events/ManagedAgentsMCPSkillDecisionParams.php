<?php

declare(strict_types=1);

namespace Anthropic\Beta\Sessions\Events;

use Anthropic\Beta\Sessions\Events\ManagedAgentsMCPSkillDecisionParams\Type;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * Allows or denies the agent's request to read an MCP skill when that request needs confirmation.
 *
 * @phpstan-import-type ManagedAgentsMCPSkillDecisionAllowParamsShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsMCPSkillDecisionAllowParams
 * @phpstan-import-type ManagedAgentsMCPSkillDecisionDenyParamsShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsMCPSkillDecisionDenyParams
 *
 * @phpstan-type ManagedAgentsMCPSkillDecisionParamsVariants = ManagedAgentsMCPSkillDecisionAllowParams|ManagedAgentsMCPSkillDecisionDenyParams
 * @phpstan-type ManagedAgentsMCPSkillDecisionParamsShape = ManagedAgentsMCPSkillDecisionParamsVariants|ManagedAgentsMCPSkillDecisionAllowParamsShape|ManagedAgentsMCPSkillDecisionDenyParamsShape
 */
final class ManagedAgentsMCPSkillDecisionParams implements ConverterSource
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
            'allow' => ManagedAgentsMCPSkillDecisionAllowParams::class,
            'deny' => ManagedAgentsMCPSkillDecisionDenyParams::class,
        ];
    }

    /**
     * Constructs the variant whose `type` matches the given value, forwarding the remaining arguments to its own `with()`.
     *
     * @return ($type is Type::ALLOW|'allow' ? ManagedAgentsMCPSkillDecisionAllowParams : ($type is Type::DENY|'deny' ? ManagedAgentsMCPSkillDecisionDenyParams : ManagedAgentsMCPSkillDecisionAllowParams|ManagedAgentsMCPSkillDecisionDenyParams))
     *
     * @throws \UnhandledMatchError
     */
    public static function with(
        Type|string $type,
        ?string $message = null,
    ): ManagedAgentsMCPSkillDecisionAllowParams|ManagedAgentsMCPSkillDecisionDenyParams {
        return match ($type) {
            Type::ALLOW, 'allow' => ManagedAgentsMCPSkillDecisionAllowParams::with(),
            Type::DENY, 'deny' => ManagedAgentsMCPSkillDecisionDenyParams::with(
                message: $message
            ),
            default => throw new \UnhandledMatchError(
                sprintf('Unhandled match case %s', var_export($type, true))
            ),
        };
    }
}
