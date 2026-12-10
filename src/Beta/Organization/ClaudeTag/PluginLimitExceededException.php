<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The update adds an entry, and the list would hold more distinct entries than the limit.
 */
final class PluginLimitExceededException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Plugin Limit Exceeded Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'plugin_limit_exceeded'
     */
    public function getErrorCode(): string
    {
        return 'plugin_limit_exceeded';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): PluginLimitExceededErrorDetails
    {
        $details = Conversion::coerce(
            PluginLimitExceededErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof PluginLimitExceededErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
