<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\ConflictException;
use Anthropic\Core\Util;

/**
 * Other changes to the organization were in progress, so nothing was saved. Repeat the request.
 */
final class IPAllowlistBusyException extends ConflictException
{
    /** @var string */
    protected const DESC = 'Anthropic IP Allowlist Busy Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'ip_allowlist_busy'
     */
    public function getErrorCode(): string
    {
        return 'ip_allowlist_busy';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): IPAllowlistBusyErrorDetails
    {
        $details = Conversion::coerce(
            IPAllowlistBusyErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof IPAllowlistBusyErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
