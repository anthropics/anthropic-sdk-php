<?php

declare(strict_types=1);

namespace Anthropic\Messages;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The request's JSON schemas can't be compiled now, usually because the organization reached its schema compilation limit. Retry after the time in the `retry-after` header.
 *
 * @phpstan-type SchemaCompilationRateLimitExceededErrorDetailsShape = array{
 *   errorCode: 'schema_compilation_rate_limit_exceeded'
 * }
 */
final class SchemaCompilationRateLimitExceededErrorDetails implements BaseModel
{
    /** @use SdkModel<SchemaCompilationRateLimitExceededErrorDetailsShape> */
    use SdkModel;

    /** @var 'schema_compilation_rate_limit_exceeded' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('schema_compilation_rate_limit_exceeded'),
    )]
    public string $errorCode = 'schema_compilation_rate_limit_exceeded';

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
     * @param 'schema_compilation_rate_limit_exceeded' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
