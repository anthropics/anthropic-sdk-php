<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Plugins;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-import-type PluginOwnerOrganizationShape from \Anthropic\Beta\Organization\Plugins\PluginOwnerOrganization
 * @phpstan-import-type PluginOwnerUserShape from \Anthropic\Beta\Organization\Plugins\PluginOwnerUser
 *
 * @phpstan-type PluginOwnerVariants = PluginOwnerOrganization|PluginOwnerUser
 * @phpstan-type PluginOwnerShape = PluginOwnerVariants|PluginOwnerOrganizationShape|PluginOwnerUserShape
 */
final class PluginOwner implements ConverterSource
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
            'organization' => PluginOwnerOrganization::class,
            'user' => PluginOwnerUser::class,
        ];
    }
}
