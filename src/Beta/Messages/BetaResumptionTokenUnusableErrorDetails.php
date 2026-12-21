<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The request could not continue from `resumption.token`. To start a new turn, remove the token and the blocks you appended, or on a Thread, create a new Thread.
 *
 * @phpstan-type BetaResumptionTokenUnusableErrorDetailsShape = array{
 *   errorCode: 'resumption_token_unusable'
 * }
 */
final class BetaResumptionTokenUnusableErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaResumptionTokenUnusableErrorDetailsShape> */
    use SdkModel;

    /** @var 'resumption_token_unusable' $errorCode */
    #[Required('error_code', type: new ConstantOf('resumption_token_unusable'))]
    public string $errorCode = 'resumption_token_unusable';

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
     * @param 'resumption_token_unusable' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
