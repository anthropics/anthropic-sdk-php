<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The credential is read-only: it is changed in claude.ai.
 */
final class BetaCredentialReadOnlyException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta Credential Read Only Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'credential_read_only'
     */
    public function getErrorCode(): string
    {
        return 'credential_read_only';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaCredentialReadOnlyErrorDetails
    {
        $details = Conversion::coerce(
            BetaCredentialReadOnlyErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaCredentialReadOnlyErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
