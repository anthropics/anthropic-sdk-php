<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The request is not supported for an organization that may use customer-managed encryption keys.
 */
final class BetaCMEKNotRuledOutException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta CMEK Not Ruled Out Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'cmek_not_ruled_out'
     */
    public function getErrorCode(): string
    {
        return 'cmek_not_ruled_out';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaCMEKNotRuledOutErrorDetails
    {
        $details = Conversion::coerce(
            BetaCMEKNotRuledOutErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaCMEKNotRuledOutErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
