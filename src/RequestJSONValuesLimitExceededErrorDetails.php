<?php

declare(strict_types=1);

namespace Anthropic;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The request body holds more JSON values than the limit. Each string, number, boolean, null, array and object counts, at any depth; object keys do not. Send a request with fewer values.
 *
 * @phpstan-type RequestJSONValuesLimitExceededErrorDetailsShape = array{
 *   errorCode: 'request_json_values_limit_exceeded'
 * }
 */
final class RequestJSONValuesLimitExceededErrorDetails implements BaseModel
{
    /** @use SdkModel<RequestJSONValuesLimitExceededErrorDetailsShape> */
    use SdkModel;

    /** @var 'request_json_values_limit_exceeded' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('request_json_values_limit_exceeded'),
    )]
    public string $errorCode = 'request_json_values_limit_exceeded';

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
     * @param 'request_json_values_limit_exceeded' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
