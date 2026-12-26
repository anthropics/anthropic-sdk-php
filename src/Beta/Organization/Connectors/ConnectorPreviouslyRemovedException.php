<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The organization enabled this connector earlier and has since removed it, and only an owner in claude.ai can enable it again, which approves the Connector Request.
 */
final class ConnectorPreviouslyRemovedException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Connector Previously Removed Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'connector_previously_removed'
     */
    public function getErrorCode(): string
    {
        return 'connector_previously_removed';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): ConnectorPreviouslyRemovedErrorDetails
    {
        $details = Conversion::coerce(
            ConnectorPreviouslyRemovedErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof ConnectorPreviouslyRemovedErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
