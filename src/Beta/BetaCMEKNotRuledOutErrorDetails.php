<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The request is not supported for an organization that may use customer-managed encryption keys.
 *
 * @phpstan-type BetaCMEKNotRuledOutErrorDetailsShape = array{
 *   errorCode: 'cmek_not_ruled_out'
 * }
 */
final class BetaCMEKNotRuledOutErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaCMEKNotRuledOutErrorDetailsShape> */
    use SdkModel;

    /** @var 'cmek_not_ruled_out' $errorCode */
    #[Required('error_code', type: new ConstantOf('cmek_not_ruled_out'))]
    public string $errorCode = 'cmek_not_ruled_out';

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
     * @param 'cmek_not_ruled_out' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
