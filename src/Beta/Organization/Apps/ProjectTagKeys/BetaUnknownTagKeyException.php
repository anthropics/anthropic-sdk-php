<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Apps\ProjectTagKeys;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * A key in `tags` does not exactly match the name of one of the organization's tag keys (case-sensitive).
 */
final class BetaUnknownTagKeyException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta Unknown Tag Key Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'unknown_tag_key'
     */
    public function getErrorCode(): string
    {
        return 'unknown_tag_key';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaUnknownTagKeyErrorDetails
    {
        $details = Conversion::coerce(
            BetaUnknownTagKeyErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaUnknownTagKeyErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
