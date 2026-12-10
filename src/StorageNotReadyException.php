<?php

declare(strict_types=1);

namespace Anthropic;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\ServiceUnavailableException;
use Anthropic\Core\Util;

/**
 * This workspace's storage isn't ready. Try again in a minute. If it still isn't ready after 10 minutes, check its status under Storage destinations in the Claude Console, then contact your Anthropic account team.
 */
final class StorageNotReadyException extends ServiceUnavailableException
{
    /** @var string */
    protected const DESC = 'Anthropic Storage Not Ready Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'storage_not_ready'
     */
    public function getErrorCode(): string
    {
        return 'storage_not_ready';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): StorageNotReadyErrorDetails
    {
        $details = Conversion::coerce(
            StorageNotReadyErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof StorageNotReadyErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
