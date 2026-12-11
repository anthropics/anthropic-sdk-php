<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-import-type IPAllowlistAdminAccessAnyAddressShape from \Anthropic\Beta\Organization\IPAllowlist\IPAllowlistAdminAccessAnyAddress
 * @phpstan-import-type IPAllowlistAdminAccessListedAddressesOnlyShape from \Anthropic\Beta\Organization\IPAllowlist\IPAllowlistAdminAccessListedAddressesOnly
 *
 * @phpstan-type IPAllowlistAdminAccessVariants = IPAllowlistAdminAccessAnyAddress|IPAllowlistAdminAccessListedAddressesOnly
 * @phpstan-type IPAllowlistAdminAccessShape = IPAllowlistAdminAccessVariants|IPAllowlistAdminAccessAnyAddressShape|IPAllowlistAdminAccessListedAddressesOnlyShape
 */
final class IPAllowlistAdminAccess implements ConverterSource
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
            'any_address' => IPAllowlistAdminAccessAnyAddress::class,
            'listed_addresses_only' => IPAllowlistAdminAccessListedAddressesOnly::class,
        ];
    }
}
