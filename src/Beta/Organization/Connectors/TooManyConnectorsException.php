<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The organization has more connectors than this endpoint can list or, with the `enabled` filter, more connector tool restrictions than it can filter by, and retrying will not help. The message says whether listing without `enabled` will.
 */
final class TooManyConnectorsException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Too Many Connectors Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'too_many_connectors'
     */
    public function getErrorCode(): string
    {
        return 'too_many_connectors';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): TooManyConnectorsErrorDetails
    {
        $details = Conversion::coerce(
            TooManyConnectorsErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof TooManyConnectorsErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
