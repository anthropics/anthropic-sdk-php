<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The request adds and removes more ranges than one request can. Make the change over several requests.
 */
final class IPAllowlistTooManyChangesException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic IP Allowlist Too Many Changes Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'ip_allowlist_too_many_changes'
     */
    public function getErrorCode(): string
    {
        return 'ip_allowlist_too_many_changes';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): IPAllowlistTooManyChangesErrorDetails
    {
        $details = Conversion::coerce(
            IPAllowlistTooManyChangesErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof IPAllowlistTooManyChangesErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
