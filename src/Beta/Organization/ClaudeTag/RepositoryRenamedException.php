<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * An added entry is a former name of a repository that is available to the organization.
 */
final class RepositoryRenamedException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Repository Renamed Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'repository_renamed'
     */
    public function getErrorCode(): string
    {
        return 'repository_renamed';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): RepositoryRenamedErrorDetails
    {
        $details = Conversion::coerce(
            RepositoryRenamedErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof RepositoryRenamedErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
