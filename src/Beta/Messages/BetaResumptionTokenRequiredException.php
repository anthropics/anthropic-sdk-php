<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * With `resumption` enabled, only a token can continue this response. Send the token from the paused response. If it has no token, start a new turn or disable `resumption`.
 */
final class BetaResumptionTokenRequiredException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta Resumption Token Required Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'resumption_token_required'
     */
    public function getErrorCode(): string
    {
        return 'resumption_token_required';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaResumptionTokenRequiredErrorDetails
    {
        $details = Conversion::coerce(
            BetaResumptionTokenRequiredErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaResumptionTokenRequiredErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
