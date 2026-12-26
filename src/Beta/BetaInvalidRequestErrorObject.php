<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-type BetaInvalidRequestErrorObjectShape = array{
 *   message: string, type: 'invalid_request_error'
 * }
 */
class BetaInvalidRequestErrorObject implements BaseModel
{
    /** @use SdkModel<BetaInvalidRequestErrorObjectShape> */
    use SdkModel;

    /**
     * The broad category of the error.
     *
     * @var 'invalid_request_error' $type
     */
    #[Required(type: new ConstantOf('invalid_request_error'))]
    public string $type = 'invalid_request_error';

    /**
     * A human-readable explanation of the error. Its wording can change, so don't match on it.
     */
    #[Required]
    public string $message;

    /**
     * `new BetaInvalidRequestErrorObject()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaInvalidRequestErrorObject::with(message: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaInvalidRequestErrorObject())->withMessage(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(string $message = 'Invalid request'): self
    {
        $self = new self;

        $self['message'] = $message;

        return $self;
    }

    /**
     * A human-readable explanation of the error. Its wording can change, so don't match on it.
     */
    public function withMessage(string $message): self
    {
        $self = clone $this;
        $self['message'] = $message;

        return $self;
    }

    /**
     * The broad category of the error.
     *
     * @param 'invalid_request_error' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}

class_alias(
    BetaInvalidRequestErrorObject::class,
    'Anthropic\Beta\BetaInvalidRequestError',
);
