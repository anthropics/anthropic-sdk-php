<?php

declare(strict_types=1);

namespace Anthropic\Messages;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The request's PDFs hold too much text, or its cited documents and web search results could be split into too many sentences. Send less text.
 */
final class DocumentTextLimitExceededException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Document Text Limit Exceeded Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'document_text_limit_exceeded'
     */
    public function getErrorCode(): string
    {
        return 'document_text_limit_exceeded';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): DocumentTextLimitExceededErrorDetails
    {
        $details = Conversion::coerce(
            DocumentTextLimitExceededErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof DocumentTextLimitExceededErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
