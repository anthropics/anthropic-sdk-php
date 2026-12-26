<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\ConflictException;
use Anthropic\Core\Util;

/**
 * The list has changed since `ip_ranges_version` was read, so nothing was saved. Read the list again.
 */
final class IPAllowlistVersionMismatchException extends ConflictException
{
    /** @var string */
    protected const DESC = 'Anthropic IP Allowlist Version Mismatch Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'ip_allowlist_version_mismatch'
     */
    public function getErrorCode(): string
    {
        return 'ip_allowlist_version_mismatch';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): IPAllowlistVersionMismatchErrorDetails
    {
        $details = Conversion::coerce(
            IPAllowlistVersionMismatchErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof IPAllowlistVersionMismatchErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
