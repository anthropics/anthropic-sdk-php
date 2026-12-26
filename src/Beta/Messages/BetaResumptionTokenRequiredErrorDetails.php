<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * With `resumption` enabled, only a token can continue this response. Send the token from the paused response. If it has no token, start a new turn or disable `resumption`.
 *
 * @phpstan-type BetaResumptionTokenRequiredErrorDetailsShape = array{
 *   errorCode: 'resumption_token_required'
 * }
 */
final class BetaResumptionTokenRequiredErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaResumptionTokenRequiredErrorDetailsShape> */
    use SdkModel;

    /** @var 'resumption_token_required' $errorCode */
    #[Required('error_code', type: new ConstantOf('resumption_token_required'))]
    public string $errorCode = 'resumption_token_required';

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
     * @param 'resumption_token_required' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
