<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Apps\ProjectTagKeys;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The tag key accepts any value except the archived values on its list, and this is one of them, so only a project that already has it can keep it. Use another value.
 */
final class BetaTagValueArchivedException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta Tag Value Archived Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'tag_value_archived'
     */
    public function getErrorCode(): string
    {
        return 'tag_value_archived';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaTagValueArchivedErrorDetails
    {
        $details = Conversion::coerce(
            BetaTagValueArchivedErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaTagValueArchivedErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
