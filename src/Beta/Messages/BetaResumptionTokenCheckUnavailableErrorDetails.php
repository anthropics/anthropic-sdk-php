<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The server cannot check `resumption.token`, for a temporary reason. The token stays usable. Send the same request again.
 *
 * @phpstan-type BetaResumptionTokenCheckUnavailableErrorDetailsShape = array{
 *   errorCode: 'resumption_token_check_unavailable'
 * }
 */
final class BetaResumptionTokenCheckUnavailableErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaResumptionTokenCheckUnavailableErrorDetailsShape> */
    use SdkModel;

    /** @var 'resumption_token_check_unavailable' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('resumption_token_check_unavailable'),
    )]
    public string $errorCode = 'resumption_token_check_unavailable';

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
     * @param 'resumption_token_check_unavailable' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
