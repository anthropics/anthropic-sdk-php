<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Plugins;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-import-type PluginTargetOrganizationShape from \Anthropic\Beta\Organization\Plugins\PluginTargetOrganization
 * @phpstan-import-type PluginTargetRBACGroupShape from \Anthropic\Beta\Organization\Plugins\PluginTargetRBACGroup
 *
 * @phpstan-type PluginInstallationTargetVariants = PluginTargetOrganization|PluginTargetRBACGroup
 * @phpstan-type PluginInstallationTargetShape = PluginInstallationTargetVariants|PluginTargetOrganizationShape|PluginTargetRBACGroupShape
 */
final class PluginInstallationTarget implements ConverterSource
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
            'organization' => PluginTargetOrganization::class,
            'rbac_group' => PluginTargetRBACGroup::class,
        ];
    }
}
