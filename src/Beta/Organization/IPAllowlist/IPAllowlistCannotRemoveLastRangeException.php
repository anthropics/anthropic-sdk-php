<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The list cannot be empty while it is enforced. Add a range, or turn enforcement off first.
 */
final class IPAllowlistCannotRemoveLastRangeException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic IP Allowlist Cannot Remove Last Range Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'ip_allowlist_cannot_remove_last_range'
     */
    public function getErrorCode(): string
    {
        return 'ip_allowlist_cannot_remove_last_range';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): IPAllowlistCannotRemoveLastRangeErrorDetails
    {
        $details = Conversion::coerce(
            IPAllowlistCannotRemoveLastRangeErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof IPAllowlistCannotRemoveLastRangeErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
