<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\OverloadedException;
use Anthropic\Core\Util;

/**
 * The server cannot check `resumption.token`, for a temporary reason. The token stays usable. Send the same request again.
 */
final class BetaResumptionTokenCheckUnavailableException extends OverloadedException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta Resumption Token Check Unavailable Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'resumption_token_check_unavailable'
     */
    public function getErrorCode(): string
    {
        return 'resumption_token_check_unavailable';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaResumptionTokenCheckUnavailableErrorDetails
    {
        $details = Conversion::coerce(
            BetaResumptionTokenCheckUnavailableErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaResumptionTokenCheckUnavailableErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
