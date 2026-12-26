<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Apps\ProjectTagKeys;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The tag key already has the maximum number of active values on its list. Archive values in claude.ai's settings first.
 */
final class BetaTooManyListedTagValuesException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta Too Many Listed Tag Values Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'too_many_listed_tag_values'
     */
    public function getErrorCode(): string
    {
        return 'too_many_listed_tag_values';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaTooManyListedTagValuesErrorDetails
    {
        $details = Conversion::coerce(
            BetaTooManyListedTagValuesErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaTooManyListedTagValuesErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
