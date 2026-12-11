<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ConnectorRequestBlocks;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\ServiceUnavailableException;
use Anthropic\Core\Util;

/**
 * The connector was enabled and the Connector Request approved, but its Connector Request Block could not be removed. Repeat the request, or delete the block, to finish.
 */
final class BlockNotRemovedException extends ServiceUnavailableException
{
    /** @var string */
    protected const DESC = 'Anthropic Block Not Removed Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'block_not_removed'
     */
    public function getErrorCode(): string
    {
        return 'block_not_removed';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BlockNotRemovedErrorDetails
    {
        $details = Conversion::coerce(
            BlockNotRemovedErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BlockNotRemovedErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
