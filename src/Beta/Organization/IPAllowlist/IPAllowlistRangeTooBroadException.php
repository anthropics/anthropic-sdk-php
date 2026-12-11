<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * A range the request adds is broader than the API accepts.
 */
final class IPAllowlistRangeTooBroadException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic IP Allowlist Range Too Broad Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'ip_allowlist_range_too_broad'
     */
    public function getErrorCode(): string
    {
        return 'ip_allowlist_range_too_broad';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): IPAllowlistRangeTooBroadErrorDetails
    {
        $details = Conversion::coerce(
            IPAllowlistRangeTooBroadErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof IPAllowlistRangeTooBroadErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
