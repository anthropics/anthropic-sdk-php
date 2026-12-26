<?php

declare(strict_types=1);

namespace Anthropic\Messages;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\RateLimitException;
use Anthropic\Core\Util;

/**
 * The request's JSON schemas can't be compiled now, usually because the organization reached its schema compilation limit. Retry after the time in the `retry-after` header.
 */
final class SchemaCompilationRateLimitExceededException extends RateLimitException
{
    /** @var string */
    protected const DESC = 'Anthropic Schema Compilation Rate Limit Exceeded Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'schema_compilation_rate_limit_exceeded'
     */
    public function getErrorCode(): string
    {
        return 'schema_compilation_rate_limit_exceeded';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): SchemaCompilationRateLimitExceededErrorDetails
    {
        $details = Conversion::coerce(
            SchemaCompilationRateLimitExceededErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof SchemaCompilationRateLimitExceededErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
