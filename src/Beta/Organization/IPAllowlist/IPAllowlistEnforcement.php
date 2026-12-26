<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-import-type IPAllowlistEnforcementEnabledShape from \Anthropic\Beta\Organization\IPAllowlist\IPAllowlistEnforcementEnabled
 * @phpstan-import-type IPAllowlistEnforcementDisabledShape from \Anthropic\Beta\Organization\IPAllowlist\IPAllowlistEnforcementDisabled
 *
 * @phpstan-type IPAllowlistEnforcementVariants = IPAllowlistEnforcementEnabled|IPAllowlistEnforcementDisabled
 * @phpstan-type IPAllowlistEnforcementShape = IPAllowlistEnforcementVariants|IPAllowlistEnforcementEnabledShape|IPAllowlistEnforcementDisabledShape
 */
final class IPAllowlistEnforcement implements ConverterSource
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
            'enabled' => IPAllowlistEnforcementEnabled::class,
            'disabled' => IPAllowlistEnforcementDisabled::class,
        ];
    }
}
