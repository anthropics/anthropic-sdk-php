<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Plugins;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-import-type PluginTargetOrganizationShape from \Anthropic\Beta\Organization\Plugins\PluginTargetOrganization
 * @phpstan-import-type PluginTargetRBACGroupShape from \Anthropic\Beta\Organization\Plugins\PluginTargetRBACGroup
 * @phpstan-import-type PluginTargetOrganizationMemberShape from \Anthropic\Beta\Organization\Plugins\PluginTargetOrganizationMember
 *
 * @phpstan-type PluginShareTargetVariants = PluginTargetOrganization|PluginTargetRBACGroup|PluginTargetOrganizationMember
 * @phpstan-type PluginShareTargetShape = PluginShareTargetVariants|PluginTargetOrganizationShape|PluginTargetRBACGroupShape|PluginTargetOrganizationMemberShape
 */
final class PluginShareTarget implements ConverterSource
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
            'organization_member' => PluginTargetOrganizationMember::class,
        ];
    }
}
