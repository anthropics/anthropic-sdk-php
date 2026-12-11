<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The list is enforced, and the new list leaves out the address the request came from.
 */
final class IPAllowlistWouldLockOutException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic IP Allowlist Would Lock Out Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'ip_allowlist_would_lock_out'
     */
    public function getErrorCode(): string
    {
        return 'ip_allowlist_would_lock_out';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): IPAllowlistWouldLockOutErrorDetails
    {
        $details = Conversion::coerce(
            IPAllowlistWouldLockOutErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof IPAllowlistWouldLockOutErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
