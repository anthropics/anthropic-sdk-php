<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * `allowed_hosts` covers a host that a read-only credential of the Bundle also covers.
 *
 * @phpstan-type BetaCredentialHostInUseErrorDetailsShape = array{
 *   credentialID: string, errorCode: 'credential_host_in_use'
 * }
 */
final class BetaCredentialHostInUseErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaCredentialHostInUseErrorDetailsShape> */
    use SdkModel;

    /** @var 'credential_host_in_use' $errorCode */
    #[Required('error_code', type: new ConstantOf('credential_host_in_use'))]
    public string $errorCode = 'credential_host_in_use';

    /**
     * That credential's identifier, starting with `apc_`.
     */
    #[Required('credential_id')]
    public string $credentialID;

    /**
     * `new BetaCredentialHostInUseErrorDetails()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaCredentialHostInUseErrorDetails::with(credentialID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaCredentialHostInUseErrorDetails())->withCredentialID(...)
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
     */
    public static function with(string $credentialID): self
    {
        $self = new self;

        $self['credentialID'] = $credentialID;

        return $self;
    }

    /**
     * That credential's identifier, starting with `apc_`.
     */
    public function withCredentialID(string $credentialID): self
    {
        $self = clone $this;
        $self['credentialID'] = $credentialID;

        return $self;
    }

    /**
     * @param 'credential_host_in_use' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
