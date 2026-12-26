<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Apps\ProjectTagKeys;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The tag key accepts any value, so this API does not list its values or add values to it. An owner can switch it to a list in claude.ai's settings.
 */
final class BetaTagKeyNotListException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta Tag Key Not List Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'tag_key_not_list'
     */
    public function getErrorCode(): string
    {
        return 'tag_key_not_list';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaTagKeyNotListErrorDetails
    {
        $details = Conversion::coerce(
            BetaTagKeyNotListErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaTagKeyNotListErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
