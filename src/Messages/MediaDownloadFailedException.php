<?php

declare(strict_types=1);

namespace Anthropic\Messages;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * One or more images or documents in the request could not be downloaded from their URLs, and trying again is not expected to help. Fix the URL of each block in `paths`, send its content another way, or remove it, then retry.
 */
final class MediaDownloadFailedException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Media Download Failed Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'media_download_failed'
     */
    public function getErrorCode(): string
    {
        return 'media_download_failed';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): MediaDownloadFailedErrorDetails
    {
        $details = Conversion::coerce(
            MediaDownloadFailedErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof MediaDownloadFailedErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
