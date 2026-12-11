<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The update adds a Plugin that is not available to the organization.
 */
final class PluginNotAvailableException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Plugin Not Available Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'plugin_not_available'
     */
    public function getErrorCode(): string
    {
        return 'plugin_not_available';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): PluginNotAvailableErrorDetails
    {
        $details = Conversion::coerce(
            PluginNotAvailableErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof PluginNotAvailableErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
