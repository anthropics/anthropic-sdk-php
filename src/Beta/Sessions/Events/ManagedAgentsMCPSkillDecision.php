<?php

declare(strict_types=1);

namespace Anthropic\Beta\Sessions\Events;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * The client's decision to allow or deny the agent's request to read an MCP skill.
 *
 * @phpstan-import-type ManagedAgentsMCPSkillDecisionAllowShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsMCPSkillDecisionAllow
 * @phpstan-import-type ManagedAgentsMCPSkillDecisionDenyShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsMCPSkillDecisionDeny
 *
 * @phpstan-type ManagedAgentsMCPSkillDecisionVariants = ManagedAgentsMCPSkillDecisionAllow|ManagedAgentsMCPSkillDecisionDeny
 * @phpstan-type ManagedAgentsMCPSkillDecisionShape = ManagedAgentsMCPSkillDecisionVariants|ManagedAgentsMCPSkillDecisionAllowShape|ManagedAgentsMCPSkillDecisionDenyShape
 */
final class ManagedAgentsMCPSkillDecision implements ConverterSource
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
            'allow' => ManagedAgentsMCPSkillDecisionAllow::class,
            'deny' => ManagedAgentsMCPSkillDecisionDeny::class,
        ];
    }
}
