<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The requested page of the report has more usage than one page can hold. Send a lower `limit` and page through the rest.
 */
final class BetaReportPageTooLargeException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta Report Page Too Large Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'report_page_too_large'
     */
    public function getErrorCode(): string
    {
        return 'report_page_too_large';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaReportPageTooLargeErrorDetails
    {
        $details = Conversion::coerce(
            BetaReportPageTooLargeErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaReportPageTooLargeErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
