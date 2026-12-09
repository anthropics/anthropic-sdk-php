<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The organization's allowlist is enforced.
 *
 * @phpstan-import-type IPAllowlistAdminAccessShape from \Anthropic\Beta\Organization\IPAllowlist\IPAllowlistAdminAccess
 * @phpstan-import-type IPAllowlistAdminAccessVariants from \Anthropic\Beta\Organization\IPAllowlist\IPAllowlistAdminAccess
 *
 * @phpstan-type IPAllowlistEnforcementEnabledShape = array{
 *   adminAccess: IPAllowlistAdminAccessShape, type: 'enabled'
 * }
 */
final class IPAllowlistEnforcementEnabled implements BaseModel
{
    /** @use SdkModel<IPAllowlistEnforcementEnabledShape> */
    use SdkModel;

    /** @var 'enabled' $type */
    #[Required(type: new ConstantOf('enabled'))]
    public string $type = 'enabled';

    /**
     * Whether people who manage the list may open its settings page from an address outside it, where that page is available. This does not exempt API keys.
     *
     * @var IPAllowlistAdminAccessVariants $adminAccess
     */
    #[Required('admin_access', union: IPAllowlistAdminAccess::class)]
    public IPAllowlistAdminAccessAnyAddress|IPAllowlistAdminAccessListedAddressesOnly $adminAccess;

    /**
     * `new IPAllowlistEnforcementEnabled()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IPAllowlistEnforcementEnabled::with(adminAccess: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IPAllowlistEnforcementEnabled())->withAdminAccess(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param IPAllowlistAdminAccessShape $adminAccess
     */
    public static function with(
        IPAllowlistAdminAccessAnyAddress|array|IPAllowlistAdminAccessListedAddressesOnly $adminAccess,
    ): self {
        $self = new self;

        $self['adminAccess'] = $adminAccess;

        return $self;
    }

    /**
     * Whether people who manage the list may open its settings page from an address outside it, where that page is available. This does not exempt API keys.
     *
     * @param IPAllowlistAdminAccessShape $adminAccess
     */
    public function withAdminAccess(
        IPAllowlistAdminAccessAnyAddress|array|IPAllowlistAdminAccessListedAddressesOnly $adminAccess,
    ): self {
        $self = clone $this;
        $self['adminAccess'] = $adminAccess;

        return $self;
    }

    /**
     * @param 'enabled' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
