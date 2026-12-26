<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ConnectorRequests\Requesters\BetaConnectorRequestRequester;

use Anthropic\Beta\Organization\Connectors\ConnectorAPIActor;
use Anthropic\Beta\Organization\Connectors\ConnectorUserActor;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * The member who asked, as a `user_actor`.
 *
 * @phpstan-import-type ConnectorUserActorShape from \Anthropic\Beta\Organization\Connectors\ConnectorUserActor
 * @phpstan-import-type ConnectorAPIActorShape from \Anthropic\Beta\Organization\Connectors\ConnectorAPIActor
 *
 * @phpstan-type ActorVariants = ConnectorUserActor|ConnectorAPIActor
 * @phpstan-type ActorShape = ActorVariants|ConnectorUserActorShape|ConnectorAPIActorShape
 */
final class Actor implements ConverterSource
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
