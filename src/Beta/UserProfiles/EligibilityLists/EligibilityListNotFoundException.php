<?php

declare(strict_types=1);

namespace Anthropic\Beta\UserProfiles\EligibilityLists;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\NotFoundException;
use Anthropic\Core\Util;

/**
 * No version of an eligibility list that the organization can read has this ID.
 */
final class EligibilityListNotFoundException extends NotFoundException
{
    /** @var string */
    protected const DESC = 'Anthropic Eligibility List Not Found Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'eligibility_list_not_found'
     */
    public function getErrorCode(): string
    {
        return 'eligibility_list_not_found';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): EligibilityListNotFoundErrorDetails
    {
        $details = Conversion::coerce(
            EligibilityListNotFoundErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof EligibilityListNotFoundErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
