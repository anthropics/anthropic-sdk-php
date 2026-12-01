<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * A folder of skills for the session's sandbox, as returned in API responses.
 *
 * @phpstan-import-type ManagedAgentsSandboxPathSkillShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsSandboxPathSkill
 * @phpstan-import-type ManagedAgentsS3MountSkillShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsS3MountSkill
 *
 * @phpstan-type ManagedAgentsSandboxSkillVariants = ManagedAgentsSandboxPathSkill|ManagedAgentsS3MountSkill
 * @phpstan-type ManagedAgentsSandboxSkillShape = ManagedAgentsSandboxSkillVariants|ManagedAgentsSandboxPathSkillShape|ManagedAgentsS3MountSkillShape
 */
final class ManagedAgentsSandboxSkill implements ConverterSource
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
            'sandbox_path' => ManagedAgentsSandboxPathSkill::class,
            's3_mount' => ManagedAgentsS3MountSkill::class,
        ];
    }
}
