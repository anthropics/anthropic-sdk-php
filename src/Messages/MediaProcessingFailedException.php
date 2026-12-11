<?php

declare(strict_types=1);

namespace Anthropic\Messages;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The content of one or more images or documents in the request is corrupt, is not the kind of file that the block takes, or cannot be rendered. Replace or remove each block in `paths`, then retry. Token counting stops at the first PDF that fails, and then lists only that block.
 */
final class MediaProcessingFailedException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Media Processing Failed Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'media_processing_failed'
     */
    public function getErrorCode(): string
    {
        return 'media_processing_failed';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): MediaProcessingFailedErrorDetails
    {
        $details = Conversion::coerce(
            MediaProcessingFailedErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof MediaProcessingFailedErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
