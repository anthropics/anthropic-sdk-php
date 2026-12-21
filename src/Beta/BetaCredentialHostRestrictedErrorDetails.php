<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The organization has a network rule that blocks requests to a host in the request or requires approval for them.
 *
 * @phpstan-type BetaCredentialHostRestrictedErrorDetailsShape = array{
 *   errorCode: 'credential_host_restricted'
 * }
 */
final class BetaCredentialHostRestrictedErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaCredentialHostRestrictedErrorDetailsShape> */
    use SdkModel;

    /** @var 'credential_host_restricted' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('credential_host_restricted'),
    )]
    public string $errorCode = 'credential_host_restricted';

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
     * @param 'credential_host_restricted' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
