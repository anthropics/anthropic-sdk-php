<?php

declare(strict_types=1);

namespace Anthropic\Organization\Workspaces;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The organization has a Business Associate Agreement (BAA), which does not cover Enterprise Frontier Safeguards, so the request changed nothing. Make the change in the Claude Console and confirm that no protected health information (PHI) will be sent to the Workspace.
 */
final class BAAConfirmationRequiredException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic BAA Confirmation Required Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'baa_confirmation_required'
     */
    public function getErrorCode(): string
    {
        return 'baa_confirmation_required';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BAAConfirmationRequiredErrorDetails
    {
        $details = Conversion::coerce(
            BAAConfirmationRequiredErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BAAConfirmationRequiredErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
