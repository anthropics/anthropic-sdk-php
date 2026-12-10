<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * Two elements of `ip_ranges` are the same network.
 */
final class IPAllowlistDuplicateRangeException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic IP Allowlist Duplicate Range Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'ip_allowlist_duplicate_range'
     */
    public function getErrorCode(): string
    {
        return 'ip_allowlist_duplicate_range';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): IPAllowlistDuplicateRangeErrorDetails
    {
        $details = Conversion::coerce(
            IPAllowlistDuplicateRangeErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof IPAllowlistDuplicateRangeErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
