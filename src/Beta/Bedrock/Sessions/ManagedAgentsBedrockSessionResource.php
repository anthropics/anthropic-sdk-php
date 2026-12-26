<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * A resource of a session's sandbox on Amazon Bedrock, as returned in API responses.
 *
 * @phpstan-import-type ManagedAgentsBedrockMemoryStoreResourceShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockMemoryStoreResource
 * @phpstan-import-type ManagedAgentsS3MountResourceShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsS3MountResource
 * @phpstan-import-type ManagedAgentsS3ObjectResourceShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsS3ObjectResource
 * @phpstan-import-type ManagedAgentsSandboxPathResourceShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsSandboxPathResource
 *
 * @phpstan-type ManagedAgentsBedrockSessionResourceVariants = ManagedAgentsBedrockMemoryStoreResource|ManagedAgentsS3MountResource|ManagedAgentsS3ObjectResource|ManagedAgentsSandboxPathResource
 * @phpstan-type ManagedAgentsBedrockSessionResourceShape = ManagedAgentsBedrockSessionResourceVariants|ManagedAgentsBedrockMemoryStoreResourceShape|ManagedAgentsS3MountResourceShape|ManagedAgentsS3ObjectResourceShape|ManagedAgentsSandboxPathResourceShape
 */
final class ManagedAgentsBedrockSessionResource implements ConverterSource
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
            'memory_store' => ManagedAgentsBedrockMemoryStoreResource::class,
            's3_mount' => ManagedAgentsS3MountResource::class,
            's3_object' => ManagedAgentsS3ObjectResource::class,
            'sandbox_path' => ManagedAgentsSandboxPathResource::class,
        ];
    }
}
