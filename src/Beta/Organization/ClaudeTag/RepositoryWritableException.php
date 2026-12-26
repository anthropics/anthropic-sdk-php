<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * An added entry of `read_only_repositories` names a repository that the Bundle grants write access to, and the request leaves `repositories` out.
 */
final class RepositoryWritableException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Repository Writable Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'repository_writable'
     */
    public function getErrorCode(): string
    {
        return 'repository_writable';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): RepositoryWritableErrorDetails
    {
        $details = Conversion::coerce(
            RepositoryWritableErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof RepositoryWritableErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
