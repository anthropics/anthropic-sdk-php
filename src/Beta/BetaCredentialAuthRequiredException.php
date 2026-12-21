<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The update lets the credential match a request that it did not match before, or changes a setting in `auth`, and leaves the secret out.
 */
final class BetaCredentialAuthRequiredException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta Credential Auth Required Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'credential_auth_required'
     */
    public function getErrorCode(): string
    {
        return 'credential_auth_required';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaCredentialAuthRequiredErrorDetails
    {
        $details = Conversion::coerce(
            BetaCredentialAuthRequiredErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaCredentialAuthRequiredErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
