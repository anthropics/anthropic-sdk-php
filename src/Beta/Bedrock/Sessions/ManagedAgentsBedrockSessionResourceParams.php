<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions;

use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionResourceParams\Type;
use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsS3MountResourceParams\MountAs;
use Anthropic\Beta\Sessions\BetaManagedAgentsMemoryStoreResourceParam;
use Anthropic\Beta\Sessions\BetaManagedAgentsMemoryStoreResourceParam\Access;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * A resource for a session's sandbox on Amazon Bedrock. With any type but `memory_store`, the session's agent must have the `read` tool enabled, or the create-session request fails with a 400 error.
 *
 * @phpstan-import-type BetaManagedAgentsMemoryStoreResourceParamShape from \Anthropic\Beta\Sessions\BetaManagedAgentsMemoryStoreResourceParam
 * @phpstan-import-type ManagedAgentsS3MountResourceParamsShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsS3MountResourceParams
 * @phpstan-import-type ManagedAgentsS3ObjectResourceParamsShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsS3ObjectResourceParams
 * @phpstan-import-type ManagedAgentsSandboxPathResourceParamsShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsSandboxPathResourceParams
 *
 * @phpstan-type ManagedAgentsBedrockSessionResourceParamsVariants = BetaManagedAgentsMemoryStoreResourceParam|ManagedAgentsS3MountResourceParams|ManagedAgentsS3ObjectResourceParams|ManagedAgentsSandboxPathResourceParams
 * @phpstan-type ManagedAgentsBedrockSessionResourceParamsShape = ManagedAgentsBedrockSessionResourceParamsVariants|BetaManagedAgentsMemoryStoreResourceParamShape|ManagedAgentsS3MountResourceParamsShape|ManagedAgentsS3ObjectResourceParamsShape|ManagedAgentsSandboxPathResourceParamsShape
 */
final class ManagedAgentsBedrockSessionResourceParams implements ConverterSource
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
            'memory_store' => BetaManagedAgentsMemoryStoreResourceParam::class,
            's3_mount' => ManagedAgentsS3MountResourceParams::class,
            's3_object' => ManagedAgentsS3ObjectResourceParams::class,
            'sandbox_path' => ManagedAgentsSandboxPathResourceParams::class,
        ];
    }

    /**
     * Constructs the variant whose `type` matches the given value, forwarding the remaining arguments to its own `with()`.
     *
     * @param Access|value-of<Access>|null $access
     * @param MountAs|value-of<MountAs>|null $mountAs
     *
     * @return ($type is Type::MEMORY_STORE|'memory_store' ? BetaManagedAgentsMemoryStoreResourceParam : ($type is Type::S3_MOUNT|'s3_mount' ? ManagedAgentsS3MountResourceParams : ($type is Type::S3_OBJECT|'s3_object' ? ManagedAgentsS3ObjectResourceParams : ($type is Type::SANDBOX_PATH|'sandbox_path' ? ManagedAgentsSandboxPathResourceParams : BetaManagedAgentsMemoryStoreResourceParam|ManagedAgentsS3MountResourceParams|ManagedAgentsS3ObjectResourceParams|ManagedAgentsSandboxPathResourceParams))))
     *
     * @throws \UnhandledMatchError
     */
    public static function with(
        Type|string $type,
        ?string $memoryStoreID = null,
        Access|string|null $access = null,
        ?string $instructions = null,
        MountAs|string|null $mountAs = null,
        ?string $mountPath = null,
        ?string $region = null,
        ?string $s3URI = null,
        ?string $description = null,
        ?bool $isOutput = null,
        ?string $path = null,
    ): BetaManagedAgentsMemoryStoreResourceParam|ManagedAgentsS3MountResourceParams|ManagedAgentsS3ObjectResourceParams|ManagedAgentsSandboxPathResourceParams {
        return match ($type) {
            Type::MEMORY_STORE, 'memory_store' => BetaManagedAgentsMemoryStoreResourceParam::with(
                memoryStoreID: $memoryStoreID ?? throw new \ArgumentCountError(
                    '$memoryStoreID is required'
                ),
                access: $access,
                instructions: $instructions,
            ),
            Type::S3_MOUNT, 's3_mount' => ManagedAgentsS3MountResourceParams::with(
                mountAs: $mountAs ?? throw new \ArgumentCountError(
                    '$mountAs is required'
                ),
                mountPath: $mountPath ?? throw new \ArgumentCountError(
                    '$mountPath is required'
                ),
                region: $region ?? throw new \ArgumentCountError(
                    '$region is required'
                ),
                s3URI: $s3URI ?? throw new \ArgumentCountError(
                    '$s3URI is required'
                ),
                description: $description,
                instructions: $instructions,
                isOutput: $isOutput,
            ),
            Type::S3_OBJECT, 's3_object' => ManagedAgentsS3ObjectResourceParams::with(
                mountPath: $mountPath ?? throw new \ArgumentCountError(
                    '$mountPath is required'
                ),
                region: $region ?? throw new \ArgumentCountError(
                    '$region is required'
                ),
                s3URI: $s3URI ?? throw new \ArgumentCountError(
                    '$s3URI is required'
                ),
                description: $description,
                instructions: $instructions,
            ),
            Type::SANDBOX_PATH, 'sandbox_path' => ManagedAgentsSandboxPathResourceParams::with(
                path: $path ?? throw new \ArgumentCountError(
                    '$path is required'
                ),
                description: $description,
                instructions: $instructions,
                isOutput: $isOutput,
            ),
            default => throw new \UnhandledMatchError(
                sprintf('Unhandled match case %s', var_export($type, true))
            ),
        };
    }
}
