<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Beta\Bedrock\Agents\ManagedAgentsSandboxSkillParams\Type;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * A folder of skills for the session's sandbox. If the folder holds a `SKILL.md` file, it is one skill. Otherwise, each direct subfolder that holds a `SKILL.md` file is a skill. The model gets a list of the skills only if the session's agent has the `bash` tool enabled. The service runs a fixed command in the sandbox to make the list, and it never asks the client to confirm that command. If the `bash` tool's permission policy is `auto`, the list can be missing. Only the settings on the session's agent count, and they apply to every agent in that agent's `multiagent` roster. The list can also be missing when the sandbox is slow to start, or when those settings change to allow it only after the session's first model request. Without the list of skills, the model gets only the folder's path, and it must find the skills itself.
 *
 * @phpstan-import-type ManagedAgentsSandboxPathSkillParamsShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsSandboxPathSkillParams
 * @phpstan-import-type ManagedAgentsS3MountSkillParamsShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsS3MountSkillParams
 *
 * @phpstan-type ManagedAgentsSandboxSkillParamsVariants = ManagedAgentsSandboxPathSkillParams|ManagedAgentsS3MountSkillParams
 * @phpstan-type ManagedAgentsSandboxSkillParamsShape = ManagedAgentsSandboxSkillParamsVariants|ManagedAgentsSandboxPathSkillParamsShape|ManagedAgentsS3MountSkillParamsShape
 */
final class ManagedAgentsSandboxSkillParams implements ConverterSource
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
            'sandbox_path' => ManagedAgentsSandboxPathSkillParams::class,
            's3_mount' => ManagedAgentsS3MountSkillParams::class,
        ];
    }

    /**
     * Constructs the variant whose `type` matches the given value, forwarding the remaining arguments to its own `with()`.
     *
     * @return ($type is Type::SANDBOX_PATH|'sandbox_path' ? ManagedAgentsSandboxPathSkillParams : ($type is Type::S3_MOUNT|'s3_mount' ? ManagedAgentsS3MountSkillParams : ManagedAgentsSandboxPathSkillParams|ManagedAgentsS3MountSkillParams))
     *
     * @throws \UnhandledMatchError
     */
    public static function with(
        Type|string $type,
        ?string $path = null,
        ?string $mountPath = null,
        ?string $region = null,
        ?string $s3URI = null,
    ): ManagedAgentsSandboxPathSkillParams|ManagedAgentsS3MountSkillParams {
        return match ($type) {
            Type::SANDBOX_PATH, 'sandbox_path' => ManagedAgentsSandboxPathSkillParams::with(
                path: $path ?? throw new \ArgumentCountError(
                    '$path is required'
                ),
            ),
            Type::S3_MOUNT, 's3_mount' => ManagedAgentsS3MountSkillParams::with(
                mountPath: $mountPath ?? throw new \ArgumentCountError(
                    '$mountPath is required'
                ),
                region: $region ?? throw new \ArgumentCountError(
                    '$region is required'
                ),
                s3URI: $s3URI ?? throw new \ArgumentCountError(
                    '$s3URI is required'
                ),
            ),
            default => throw new \UnhandledMatchError(
                sprintf('Unhandled match case %s', var_export($type, true))
            ),
        };
    }
}
