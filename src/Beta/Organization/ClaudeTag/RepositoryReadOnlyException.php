<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * An added entry of `repositories` would raise read-only access that the Bundle grants, and the request leaves `read_only_repositories` out.
 */
final class RepositoryReadOnlyException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Repository Read Only Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'repository_read_only'
     */
    public function getErrorCode(): string
    {
        return 'repository_read_only';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): RepositoryReadOnlyErrorDetails
    {
        $details = Conversion::coerce(
            RepositoryReadOnlyErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof RepositoryReadOnlyErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
