<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * An added entry names nothing available to the organization.
 */
final class RepositoryNotAvailableException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Repository Not Available Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'repository_not_available'
     */
    public function getErrorCode(): string
    {
        return 'repository_not_available';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): RepositoryNotAvailableErrorDetails
    {
        $details = Conversion::coerce(
            RepositoryNotAvailableErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof RepositoryNotAvailableErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
