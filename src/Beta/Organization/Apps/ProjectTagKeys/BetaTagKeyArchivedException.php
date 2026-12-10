<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Apps\ProjectTagKeys;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The tag key is archived. Values cannot be added to it, and a project's value for it can only be removed or sent back unchanged.
 */
final class BetaTagKeyArchivedException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta Tag Key Archived Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'tag_key_archived'
     */
    public function getErrorCode(): string
    {
        return 'tag_key_archived';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaTagKeyArchivedErrorDetails
    {
        $details = Conversion::coerce(
            BetaTagKeyArchivedErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaTagKeyArchivedErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
