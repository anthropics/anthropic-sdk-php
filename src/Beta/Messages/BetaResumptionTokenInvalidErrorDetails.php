<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * `resumption.token` is malformed or was not issued by Anthropic. Send the token from the paused response, unchanged.
 *
 * @phpstan-type BetaResumptionTokenInvalidErrorDetailsShape = array{
 *   errorCode: 'resumption_token_invalid'
 * }
 */
final class BetaResumptionTokenInvalidErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaResumptionTokenInvalidErrorDetailsShape> */
    use SdkModel;

    /** @var 'resumption_token_invalid' $errorCode */
    #[Required('error_code', type: new ConstantOf('resumption_token_invalid'))]
    public string $errorCode = 'resumption_token_invalid';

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
     * @param 'resumption_token_invalid' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
