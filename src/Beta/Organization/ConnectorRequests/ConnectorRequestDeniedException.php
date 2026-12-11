<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ConnectorRequests;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The Connector Request was denied and no member is waiting on it, so it cannot be approved. Enable the connector in claude.ai's settings, or remove any Connector Request Block and approve after a member asks again.
 */
final class ConnectorRequestDeniedException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Connector Request Denied Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'connector_request_denied'
     */
    public function getErrorCode(): string
    {
        return 'connector_request_denied';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): ConnectorRequestDeniedErrorDetails
    {
        $details = Conversion::coerce(
            ConnectorRequestDeniedErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof ConnectorRequestDeniedErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
