<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The update lets the credential match a request that it did not match before, or changes a setting in `auth`, and leaves the secret out.
 *
 * @phpstan-type BetaCredentialAuthRequiredErrorDetailsShape = array{
 *   errorCode: 'credential_auth_required'
 * }
 */
final class BetaCredentialAuthRequiredErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaCredentialAuthRequiredErrorDetailsShape> */
    use SdkModel;

    /** @var 'credential_auth_required' $errorCode */
    #[Required('error_code', type: new ConstantOf('credential_auth_required'))]
    public string $errorCode = 'credential_auth_required';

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
     * @param 'credential_auth_required' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
