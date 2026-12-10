<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ConnectorRequestBlocks;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\ServiceUnavailableException;
use Anthropic\Core\Util;

/**
 * The members waiting on the connector were denied, but the Connector Request Block could not be recorded. Repeat the request to finish.
 */
final class BlockNotRecordedException extends ServiceUnavailableException
{
    /** @var string */
    protected const DESC = 'Anthropic Block Not Recorded Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'block_not_recorded'
     */
    public function getErrorCode(): string
    {
        return 'block_not_recorded';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BlockNotRecordedErrorDetails
    {
        $details = Conversion::coerce(
            BlockNotRecordedErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BlockNotRecordedErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
