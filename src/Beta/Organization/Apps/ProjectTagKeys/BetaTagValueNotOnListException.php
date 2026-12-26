<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Apps\ProjectTagKeys;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The tag key accepts only its active listed values, or the value the project already has. Add the value to the list first; an archived value must be made active again in claude.ai's settings.
 */
final class BetaTagValueNotOnListException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta Tag Value Not On List Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'tag_value_not_on_list'
     */
    public function getErrorCode(): string
    {
        return 'tag_value_not_on_list';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaTagValueNotOnListErrorDetails
    {
        $details = Conversion::coerce(
            BetaTagValueNotOnListErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaTagValueNotOnListErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
