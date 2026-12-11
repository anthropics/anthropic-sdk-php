<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The request is not supported for an organization that uses customer-managed encryption keys.
 *
 * @phpstan-type BetaCMEKOperationUnsupportedErrorDetailsShape = array{
 *   errorCode: 'cmek_operation_unsupported'
 * }
 */
final class BetaCMEKOperationUnsupportedErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaCMEKOperationUnsupportedErrorDetailsShape> */
    use SdkModel;

    /** @var 'cmek_operation_unsupported' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('cmek_operation_unsupported'),
    )]
    public string $errorCode = 'cmek_operation_unsupported';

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
     * @param 'cmek_operation_unsupported' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
