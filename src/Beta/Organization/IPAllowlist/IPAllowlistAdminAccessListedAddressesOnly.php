<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * People who manage the list must open its settings page from a listed address.
 *
 * @phpstan-type IPAllowlistAdminAccessListedAddressesOnlyShape = array{
 *   type: 'listed_addresses_only'
 * }
 */
final class IPAllowlistAdminAccessListedAddressesOnly implements BaseModel
{
    /** @use SdkModel<IPAllowlistAdminAccessListedAddressesOnlyShape> */
    use SdkModel;

    /** @var 'listed_addresses_only' $type */
    #[Required(type: new ConstantOf('listed_addresses_only'))]
    public string $type = 'listed_addresses_only';

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(): self
    {
        return new self;
    }

    /**
     * @param 'listed_addresses_only' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
