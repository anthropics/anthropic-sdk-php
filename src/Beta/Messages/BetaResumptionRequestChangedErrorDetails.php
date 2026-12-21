<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The request differs from the paused request in a field that it must keep, or the blocks you appended are not the complete blocks returned before the pause. The message names the first field that differs. Send the same value, or the complete blocks.
 *
 * @phpstan-type BetaResumptionRequestChangedErrorDetailsShape = array{
 *   errorCode: 'resumption_request_changed'
 * }
 */
final class BetaResumptionRequestChangedErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaResumptionRequestChangedErrorDetailsShape> */
    use SdkModel;

    /** @var 'resumption_request_changed' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('resumption_request_changed'),
    )]
    public string $errorCode = 'resumption_request_changed';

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
     * @param 'resumption_request_changed' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
