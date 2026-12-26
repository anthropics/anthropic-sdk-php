<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\MemoryStores\MemoryVersions;

use Anthropic\Beta\Bedrock\Agents\ManagedAgentsIAMUserActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsPersonActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsRoleActor;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsRootUserActor;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * Who wrote a memory version. A write through a memory tool is a `session_actor`. A write through the API is the caller, with the fields `created_by` has on a memory store. Treat a `type` you don't know as an unknown writer.
 *
 * @phpstan-import-type BetaManagedAgentsBedrockSessionActorShape from \Anthropic\Beta\Bedrock\MemoryStores\MemoryVersions\BetaManagedAgentsBedrockSessionActor
 * @phpstan-import-type ManagedAgentsPersonActorShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsPersonActor
 * @phpstan-import-type ManagedAgentsRoleActorShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsRoleActor
 * @phpstan-import-type ManagedAgentsIAMUserActorShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsIAMUserActor
 * @phpstan-import-type ManagedAgentsRootUserActorShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsRootUserActor
 *
 * @phpstan-type BetaManagedAgentsBedrockMemoryActorVariants = BetaManagedAgentsBedrockSessionActor|ManagedAgentsPersonActor|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor
 * @phpstan-type BetaManagedAgentsBedrockMemoryActorShape = BetaManagedAgentsBedrockMemoryActorVariants|BetaManagedAgentsBedrockSessionActorShape|ManagedAgentsPersonActorShape|ManagedAgentsRoleActorShape|ManagedAgentsIAMUserActorShape|ManagedAgentsRootUserActorShape
 */
final class BetaManagedAgentsBedrockMemoryActor implements ConverterSource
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
            'session_actor' => BetaManagedAgentsBedrockSessionActor::class,
            'person_actor' => ManagedAgentsPersonActor::class,
            'role_actor' => ManagedAgentsRoleActor::class,
            'iam_user_actor' => ManagedAgentsIAMUserActor::class,
            'root_user_actor' => ManagedAgentsRootUserActor::class,
        ];
    }
}
