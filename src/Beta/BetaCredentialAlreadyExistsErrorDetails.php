<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Another credential of the Bundle has the same `allowed_hosts` and `path_prefixes`.
 *
 * @phpstan-type BetaCredentialAlreadyExistsErrorDetailsShape = array{
 *   credentialID: string, errorCode: 'credential_already_exists'
 * }
 */
final class BetaCredentialAlreadyExistsErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaCredentialAlreadyExistsErrorDetailsShape> */
    use SdkModel;

    /** @var 'credential_already_exists' $errorCode */
    #[Required('error_code', type: new ConstantOf('credential_already_exists'))]
    public string $errorCode = 'credential_already_exists';

    /**
     * That credential's identifier, starting with `apc_`.
     */
    #[Required('credential_id')]
    public string $credentialID;

    /**
     * `new BetaCredentialAlreadyExistsErrorDetails()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaCredentialAlreadyExistsErrorDetails::with(credentialID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaCredentialAlreadyExistsErrorDetails())->withCredentialID(...)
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
     * @param 'credential_already_exists' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
