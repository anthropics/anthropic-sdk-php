<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The Bundle holds as many Bundle Domains as it can. Only a create returns this.
 */
final class DomainLimitExceededException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Domain Limit Exceeded Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'domain_limit_exceeded'
     */
    public function getErrorCode(): string
    {
        return 'domain_limit_exceeded';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): DomainLimitExceededErrorDetails
    {
        $details = Conversion::coerce(
            DomainLimitExceededErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof DomainLimitExceededErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
