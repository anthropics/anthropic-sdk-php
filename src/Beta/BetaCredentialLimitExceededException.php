<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The Bundle holds as many credentials as it can. Only a create returns this.
 */
final class BetaCredentialLimitExceededException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta Credential Limit Exceeded Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'credential_limit_exceeded'
     */
    public function getErrorCode(): string
    {
        return 'credential_limit_exceeded';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaCredentialLimitExceededErrorDetails
    {
        $details = Conversion::coerce(
            BetaCredentialLimitExceededErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaCredentialLimitExceededErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
