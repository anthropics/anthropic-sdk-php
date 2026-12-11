<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * A tag value is not a string of 1 to 256 characters with no leading or trailing whitespace, no `anthropic:` prefix in any letter case, and no control, line-break, invisible or blank-looking characters. A project's tags also take `null`, which removes a key's value.
 */
final class BetaInvalidTagValueException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta Invalid Tag Value Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'invalid_tag_value'
     */
    public function getErrorCode(): string
    {
        return 'invalid_tag_value';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaInvalidTagValueErrorDetails
    {
        $details = Conversion::coerce(
            BetaInvalidTagValueErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaInvalidTagValueErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
