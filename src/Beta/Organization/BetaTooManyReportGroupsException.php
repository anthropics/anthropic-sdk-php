<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * A day in the report has usage in more groups than the report can return. The error message names the endpoint to use instead.
 */
final class BetaTooManyReportGroupsException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta Too Many Report Groups Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'too_many_report_groups'
     */
    public function getErrorCode(): string
    {
        return 'too_many_report_groups';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaTooManyReportGroupsErrorDetails
    {
        $details = Conversion::coerce(
            BetaTooManyReportGroupsErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaTooManyReportGroupsErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
