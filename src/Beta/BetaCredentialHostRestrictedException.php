<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The organization has a network rule that blocks requests to a host in the request or requires approval for them.
 */
final class BetaCredentialHostRestrictedException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta Credential Host Restricted Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'credential_host_restricted'
     */
    public function getErrorCode(): string
    {
        return 'credential_host_restricted';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaCredentialHostRestrictedErrorDetails
    {
        $details = Conversion::coerce(
            BetaCredentialHostRestrictedErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaCredentialHostRestrictedErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
