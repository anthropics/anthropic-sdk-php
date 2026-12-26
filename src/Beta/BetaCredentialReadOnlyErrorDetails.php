<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The credential is read-only: it is changed in claude.ai.
 *
 * @phpstan-type BetaCredentialReadOnlyErrorDetailsShape = array{
 *   errorCode: 'credential_read_only'
 * }
 */
final class BetaCredentialReadOnlyErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaCredentialReadOnlyErrorDetailsShape> */
    use SdkModel;

    /** @var 'credential_read_only' $errorCode */
    #[Required('error_code', type: new ConstantOf('credential_read_only'))]
    public string $errorCode = 'credential_read_only';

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
     * @param 'credential_read_only' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
