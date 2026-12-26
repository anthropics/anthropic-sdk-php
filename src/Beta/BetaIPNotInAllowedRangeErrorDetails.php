<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The organization's IP allowlist is enforced, and the request came from an address outside it or from an unknown address.
 *
 * @phpstan-type BetaIPNotInAllowedRangeErrorDetailsShape = array{
 *   errorCode: 'ip_not_in_allowed_range'
 * }
 */
final class BetaIPNotInAllowedRangeErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaIPNotInAllowedRangeErrorDetailsShape> */
    use SdkModel;

    /** @var 'ip_not_in_allowed_range' $errorCode */
    #[Required('error_code', type: new ConstantOf('ip_not_in_allowed_range'))]
    public string $errorCode = 'ip_not_in_allowed_range';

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
     * @param 'ip_not_in_allowed_range' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
