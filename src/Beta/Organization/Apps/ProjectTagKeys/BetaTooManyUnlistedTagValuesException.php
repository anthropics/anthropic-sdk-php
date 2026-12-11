<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Apps\ProjectTagKeys;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The tag key accepts any value and has reached its limit of different values that are not on its list. Use a value it has had before, use another tag key, or have an owner switch it to a list in claude.ai's settings and add the value to the list.
 */
final class BetaTooManyUnlistedTagValuesException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta Too Many Unlisted Tag Values Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'too_many_unlisted_tag_values'
     */
    public function getErrorCode(): string
    {
        return 'too_many_unlisted_tag_values';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaTooManyUnlistedTagValuesErrorDetails
    {
        $details = Conversion::coerce(
            BetaTooManyUnlistedTagValuesErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaTooManyUnlistedTagValuesErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
