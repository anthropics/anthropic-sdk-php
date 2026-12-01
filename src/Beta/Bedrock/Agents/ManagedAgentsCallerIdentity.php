<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * The caller that made a request: a person or an IAM role.
 *
 * @phpstan-import-type ManagedAgentsPersonActorShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsPersonActor
 * @phpstan-import-type ManagedAgentsRoleActorShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsRoleActor
 *
 * @phpstan-type ManagedAgentsCallerIdentityVariants = ManagedAgentsPersonActor|ManagedAgentsRoleActor
 * @phpstan-type ManagedAgentsCallerIdentityShape = ManagedAgentsCallerIdentityVariants|ManagedAgentsPersonActorShape|ManagedAgentsRoleActorShape
 */
final class ManagedAgentsCallerIdentity implements ConverterSource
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
            'person_actor' => ManagedAgentsPersonActor::class,
            'role_actor' => ManagedAgentsRoleActor::class,
        ];
    }
}
