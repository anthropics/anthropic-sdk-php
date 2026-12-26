<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors\Connector;

use Anthropic\Beta\Organization\Connectors\ConnectorAPIActor;
use Anthropic\Beta\Organization\Connectors\ConnectorSystemActor;
use Anthropic\Beta\Organization\Connectors\ConnectorUserActor;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * Who added the connector: a `user_actor` for a member, an `api_actor` for an Admin API key, or a `system_actor` for an automated Anthropic process (see its `service`). null when this is not known: a connector at the URL of one of the default connectors Anthropic adds to organizations, added before 2026-07-01 UTC, when either Anthropic or a member may have added it; or, rarely, one added by an account that no longer exists. A `user_actor`'s `name` and `email_address` are null once the person has left the organization or deleted their account.
 *
 * @phpstan-import-type ConnectorUserActorShape from \Anthropic\Beta\Organization\Connectors\ConnectorUserActor
 * @phpstan-import-type ConnectorAPIActorShape from \Anthropic\Beta\Organization\Connectors\ConnectorAPIActor
 * @phpstan-import-type ConnectorSystemActorShape from \Anthropic\Beta\Organization\Connectors\ConnectorSystemActor
 *
 * @phpstan-type CreatedByVariants = ConnectorUserActor|ConnectorAPIActor|ConnectorSystemActor
 * @phpstan-type CreatedByShape = CreatedByVariants|ConnectorUserActorShape|ConnectorAPIActorShape|ConnectorSystemActorShape
 */
final class CreatedBy implements ConverterSource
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
            'user_actor' => ConnectorUserActor::class,
            'api_actor' => ConnectorAPIActor::class,
            'system_actor' => ConnectorSystemActor::class,
        ];
    }
}
