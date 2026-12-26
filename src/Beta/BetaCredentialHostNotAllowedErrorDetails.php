<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The request includes a host that no credential may reach.
 *
 * @phpstan-type BetaCredentialHostNotAllowedErrorDetailsShape = array{
 *   errorCode: 'credential_host_not_allowed'
 * }
 */
final class BetaCredentialHostNotAllowedErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaCredentialHostNotAllowedErrorDetailsShape> */
    use SdkModel;

    /** @var 'credential_host_not_allowed' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('credential_host_not_allowed'),
    )]
    public string $errorCode = 'credential_host_not_allowed';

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
     * @param 'credential_host_not_allowed' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
