<?php

declare(strict_types=1);

namespace Anthropic;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The request body holds more JSON values than the limit. Each string, number, boolean, null, array and object counts, at any depth; object keys do not. Send a request with fewer values.
 */
final class RequestJSONValuesLimitExceededException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Request JSON Values Limit Exceeded Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'request_json_values_limit_exceeded'
     */
    public function getErrorCode(): string
    {
        return 'request_json_values_limit_exceeded';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): RequestJSONValuesLimitExceededErrorDetails
    {
        $details = Conversion::coerce(
            RequestJSONValuesLimitExceededErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof RequestJSONValuesLimitExceededErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
