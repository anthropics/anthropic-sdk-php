<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The request could not continue from `resumption.token`. To start a new turn, remove the token and the blocks you appended, or on a Thread, create a new Thread.
 */
final class BetaResumptionTokenUnusableException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta Resumption Token Unusable Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'resumption_token_unusable'
     */
    public function getErrorCode(): string
    {
        return 'resumption_token_unusable';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaResumptionTokenUnusableErrorDetails
    {
        $details = Conversion::coerce(
            BetaResumptionTokenUnusableErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaResumptionTokenUnusableErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
