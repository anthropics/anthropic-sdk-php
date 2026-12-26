<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The organization has reached the limit on Bundles.
 */
final class BundleLimitExceededException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Bundle Limit Exceeded Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'bundle_limit_exceeded'
     */
    public function getErrorCode(): string
    {
        return 'bundle_limit_exceeded';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BundleLimitExceededErrorDetails
    {
        $details = Conversion::coerce(
            BundleLimitExceededErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BundleLimitExceededErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
