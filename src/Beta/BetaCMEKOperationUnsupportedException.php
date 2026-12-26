<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The request is not supported for an organization that uses customer-managed encryption keys.
 */
final class BetaCMEKOperationUnsupportedException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta CMEK Operation Unsupported Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'cmek_operation_unsupported'
     */
    public function getErrorCode(): string
    {
        return 'cmek_operation_unsupported';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaCMEKOperationUnsupportedErrorDetails
    {
        $details = Conversion::coerce(
            BetaCMEKOperationUnsupportedErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaCMEKOperationUnsupportedErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
