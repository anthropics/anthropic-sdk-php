<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Plugins;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-import-type PluginUserActorShape from \Anthropic\Beta\Organization\Plugins\PluginUserActor
 * @phpstan-import-type PluginAPIActorShape from \Anthropic\Beta\Organization\Plugins\PluginAPIActor
 *
 * @phpstan-type PluginActorVariants = PluginUserActor|PluginAPIActor
 * @phpstan-type PluginActorShape = PluginActorVariants|PluginUserActorShape|PluginAPIActorShape
 */
final class PluginActor implements ConverterSource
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
            'user_actor' => PluginUserActor::class,
            'api_actor' => PluginAPIActor::class,
        ];
    }
}
