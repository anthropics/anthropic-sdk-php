<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ConnectorRequests;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The Connector Request is already approved and no member is waiting on it, so it cannot be denied. Set a Connector Request Block if members should not be able to ask for the connector again.
 */
final class ConnectorRequestApprovedException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Connector Request Approved Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'connector_request_approved'
     */
    public function getErrorCode(): string
    {
        return 'connector_request_approved';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): ConnectorRequestApprovedErrorDetails
    {
        $details = Conversion::coerce(
            ConnectorRequestApprovedErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof ConnectorRequestApprovedErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
