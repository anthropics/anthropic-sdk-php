<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * The caller that made a request: a person, an IAM role, an IAM user or an AWS account's root user. Treat a `type` you don't know as an unknown caller.
 *
 * @phpstan-import-type ManagedAgentsPersonActorShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsPersonActor
 * @phpstan-import-type ManagedAgentsRoleActorShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsRoleActor
 * @phpstan-import-type ManagedAgentsIAMUserActorShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsIAMUserActor
 * @phpstan-import-type ManagedAgentsRootUserActorShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsRootUserActor
 *
 * @phpstan-type ManagedAgentsCallerIdentityVariants = ManagedAgentsPersonActor|ManagedAgentsRoleActor|ManagedAgentsIAMUserActor|ManagedAgentsRootUserActor
 * @phpstan-type ManagedAgentsCallerIdentityShape = ManagedAgentsCallerIdentityVariants|ManagedAgentsPersonActorShape|ManagedAgentsRoleActorShape|ManagedAgentsIAMUserActorShape|ManagedAgentsRootUserActorShape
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
            'iam_user_actor' => ManagedAgentsIAMUserActor::class,
            'root_user_actor' => ManagedAgentsRootUserActor::class,
        ];
    }
}
