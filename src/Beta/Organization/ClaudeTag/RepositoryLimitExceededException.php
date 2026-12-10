<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The update adds an entry, and the request or the Bundle would hold more than the limit.
 */
final class RepositoryLimitExceededException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Repository Limit Exceeded Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'repository_limit_exceeded'
     */
    public function getErrorCode(): string
    {
        return 'repository_limit_exceeded';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): RepositoryLimitExceededErrorDetails
    {
        $details = Conversion::coerce(
            RepositoryLimitExceededErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof RepositoryLimitExceededErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
