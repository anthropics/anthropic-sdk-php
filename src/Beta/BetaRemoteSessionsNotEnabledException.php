<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\PermissionDeniedException;
use Anthropic\Core\Util;

/**
 * Remote sessions are not enabled for the organization.
 */
final class BetaRemoteSessionsNotEnabledException extends PermissionDeniedException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta Remote Sessions Not Enabled Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'remote_sessions_not_enabled'
     */
    public function getErrorCode(): string
    {
        return 'remote_sessions_not_enabled';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaRemoteSessionsNotEnabledErrorDetails
    {
        $details = Conversion::coerce(
            BetaRemoteSessionsNotEnabledErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaRemoteSessionsNotEnabledErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
