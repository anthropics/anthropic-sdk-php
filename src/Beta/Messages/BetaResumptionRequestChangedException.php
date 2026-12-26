<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The request differs from the paused request in a field that it must keep, or the blocks you appended are not the complete blocks returned before the pause. The message names the first field that differs. Send the same value, or the complete blocks.
 */
final class BetaResumptionRequestChangedException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta Resumption Request Changed Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'resumption_request_changed'
     */
    public function getErrorCode(): string
    {
        return 'resumption_request_changed';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaResumptionRequestChangedErrorDetails
    {
        $details = Conversion::coerce(
            BetaResumptionRequestChangedErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaResumptionRequestChangedErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
