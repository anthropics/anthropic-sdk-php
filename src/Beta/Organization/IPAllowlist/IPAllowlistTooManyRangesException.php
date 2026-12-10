<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The list would grow past the most ranges it can hold.
 */
final class IPAllowlistTooManyRangesException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic IP Allowlist Too Many Ranges Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'ip_allowlist_too_many_ranges'
     */
    public function getErrorCode(): string
    {
        return 'ip_allowlist_too_many_ranges';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): IPAllowlistTooManyRangesErrorDetails
    {
        $details = Conversion::coerce(
            IPAllowlistTooManyRangesErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof IPAllowlistTooManyRangesErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
