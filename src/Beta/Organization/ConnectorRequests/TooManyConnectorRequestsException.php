<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ConnectorRequests;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * There are more connector requests than this endpoint can read in one call, and retrying will not help. The message says which filter, if any, narrows the call.
 */
final class TooManyConnectorRequestsException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Too Many Connector Requests Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'too_many_connector_requests'
     */
    public function getErrorCode(): string
    {
        return 'too_many_connector_requests';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): TooManyConnectorRequestsErrorDetails
    {
        $details = Conversion::coerce(
            TooManyConnectorRequestsErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof TooManyConnectorRequestsErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
