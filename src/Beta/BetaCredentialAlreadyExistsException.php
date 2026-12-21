<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\ConflictException;
use Anthropic\Core\Util;

/**
 * Another credential of the Bundle has the same `allowed_hosts` and `path_prefixes`.
 */
final class BetaCredentialAlreadyExistsException extends ConflictException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta Credential Already Exists Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'credential_already_exists'
     */
    public function getErrorCode(): string
    {
        return 'credential_already_exists';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaCredentialAlreadyExistsErrorDetails
    {
        $details = Conversion::coerce(
            BetaCredentialAlreadyExistsErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaCredentialAlreadyExistsErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
