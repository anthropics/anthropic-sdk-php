<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors\Connector;

use Anthropic\Beta\Organization\Connectors\ConnectorAPIActor;
use Anthropic\Beta\Organization\Connectors\ConnectorUserActor;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * Who last changed the connector's own settings; null until someone has, or when the last change was Anthropic's. A `user_actor`'s `name` and `email_address` follow the same rule as on `created_by`.
 *
 * @phpstan-import-type ConnectorUserActorShape from \Anthropic\Beta\Organization\Connectors\ConnectorUserActor
 * @phpstan-import-type ConnectorAPIActorShape from \Anthropic\Beta\Organization\Connectors\ConnectorAPIActor
 *
 * @phpstan-type UpdatedByVariants = ConnectorUserActor|ConnectorAPIActor
 * @phpstan-type UpdatedByShape = UpdatedByVariants|ConnectorUserActorShape|ConnectorAPIActorShape
 */
final class UpdatedBy implements ConverterSource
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
        ];
    }
}
