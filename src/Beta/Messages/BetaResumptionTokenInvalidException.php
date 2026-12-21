<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * `resumption.token` is malformed or was not issued by Anthropic. Send the token from the paused response, unchanged.
 */
final class BetaResumptionTokenInvalidException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta Resumption Token Invalid Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'resumption_token_invalid'
     */
    public function getErrorCode(): string
    {
        return 'resumption_token_invalid';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaResumptionTokenInvalidErrorDetails
    {
        $details = Conversion::coerce(
            BetaResumptionTokenInvalidErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaResumptionTokenInvalidErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
