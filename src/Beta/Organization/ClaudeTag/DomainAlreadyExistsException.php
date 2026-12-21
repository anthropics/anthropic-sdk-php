<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\ConflictException;
use Anthropic\Core\Util;

/**
 * Another Bundle Domain of the Bundle has the same `match` and `action`.
 */
final class DomainAlreadyExistsException extends ConflictException
{
    /** @var string */
    protected const DESC = 'Anthropic Domain Already Exists Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'domain_already_exists'
     */
    public function getErrorCode(): string
    {
        return 'domain_already_exists';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): DomainAlreadyExistsErrorDetails
    {
        $details = Conversion::coerce(
            DomainAlreadyExistsErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof DomainAlreadyExistsErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
