<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * Enabling the connector needs input that only claude.ai's settings can take, so it cannot be enabled through this API. An owner who enables it in claude.ai approves the Connector Request.
 */
final class ConnectorRequiresSetupException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Connector Requires Setup Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'connector_requires_setup'
     */
    public function getErrorCode(): string
    {
        return 'connector_requires_setup';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): ConnectorRequiresSetupErrorDetails
    {
        $details = Conversion::coerce(
            ConnectorRequiresSetupErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof ConnectorRequiresSetupErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
