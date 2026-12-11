<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * People who manage the list may open its settings page from any address.
 *
 * @phpstan-type IPAllowlistAdminAccessAnyAddressShape = array{type: 'any_address'}
 */
final class IPAllowlistAdminAccessAnyAddress implements BaseModel
{
    /** @use SdkModel<IPAllowlistAdminAccessAnyAddressShape> */
    use SdkModel;

    /** @var 'any_address' $type */
    #[Required(type: new ConstantOf('any_address'))]
    public string $type = 'any_address';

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
     * @param 'any_address' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
