<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\PermissionDeniedException;
use Anthropic\Core\Util;

/**
 * The organization's IP allowlist is enforced, and the request came from an address outside it or from an unknown address.
 */
final class BetaIPNotInAllowedRangeException extends PermissionDeniedException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta IP Not In Allowed Range Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'ip_not_in_allowed_range'
     */
    public function getErrorCode(): string
    {
        return 'ip_not_in_allowed_range';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaIPNotInAllowedRangeErrorDetails
    {
        $details = Conversion::coerce(
            BetaIPNotInAllowedRangeErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaIPNotInAllowedRangeErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
