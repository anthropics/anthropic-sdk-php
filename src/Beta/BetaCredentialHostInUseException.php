<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\ConflictException;
use Anthropic\Core\Util;

/**
 * `allowed_hosts` covers a host that a read-only credential of the Bundle also covers.
 */
final class BetaCredentialHostInUseException extends ConflictException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta Credential Host In Use Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'credential_host_in_use'
     */
    public function getErrorCode(): string
    {
        return 'credential_host_in_use';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaCredentialHostInUseErrorDetails
    {
        $details = Conversion::coerce(
            BetaCredentialHostInUseErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaCredentialHostInUseErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
