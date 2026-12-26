<?php

declare(strict_types=1);

namespace Anthropic\Beta\UserProfiles\EligibilityLists;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\NotFoundException;
use Anthropic\Core\Util;

/**
 * The version's file has been retired. List the versions again and download the newest.
 */
final class EligibilityListFileRetiredException extends NotFoundException
{
    /** @var string */
    protected const DESC = 'Anthropic Eligibility List File Retired Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'eligibility_list_file_retired'
     */
    public function getErrorCode(): string
    {
        return 'eligibility_list_file_retired';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): EligibilityListFileRetiredErrorDetails
    {
        $details = Conversion::coerce(
            EligibilityListFileRetiredErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof EligibilityListFileRetiredErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
