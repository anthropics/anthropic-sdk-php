<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\PermissionDeniedException;
use Anthropic\Core\Util;

/**
 * Anthropic sets this organization's IP allowlist, so only Anthropic support can change it.
 */
final class IPAllowlistChangesDisabledException extends PermissionDeniedException
{
    /** @var string */
    protected const DESC = 'Anthropic IP Allowlist Changes Disabled Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'ip_allowlist_changes_disabled'
     */
    public function getErrorCode(): string
    {
        return 'ip_allowlist_changes_disabled';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): IPAllowlistChangesDisabledErrorDetails
    {
        $details = Conversion::coerce(
            IPAllowlistChangesDisabledErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof IPAllowlistChangesDisabledErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
