<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The Bundle Domain is read-only.
 */
final class DomainReadOnlyException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Domain Read Only Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'domain_read_only'
     */
    public function getErrorCode(): string
    {
        return 'domain_read_only';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): DomainReadOnlyErrorDetails
    {
        $details = Conversion::coerce(
            DomainReadOnlyErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof DomainReadOnlyErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
