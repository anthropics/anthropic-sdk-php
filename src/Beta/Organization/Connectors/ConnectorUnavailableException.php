<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The connector cannot be enabled for the organization, through this API or in claude.ai: for example, the connector directory no longer lists it or does not offer it to the organization. Deny the Connector Request so that the members waiting on it are answered.
 */
final class ConnectorUnavailableException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Connector Unavailable Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'connector_unavailable'
     */
    public function getErrorCode(): string
    {
        return 'connector_unavailable';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): ConnectorUnavailableErrorDetails
    {
        $details = Conversion::coerce(
            ConnectorUnavailableErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof ConnectorUnavailableErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
