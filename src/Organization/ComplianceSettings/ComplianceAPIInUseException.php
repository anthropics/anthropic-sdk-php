<?php

declare(strict_types=1);

namespace Anthropic\Organization\ComplianceSettings;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The Compliance API can't be disabled because the organization has a feature that requires it. The error message says which feature. For help, contact Anthropic support.
 */
final class ComplianceAPIInUseException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Compliance API In Use Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'compliance_api_in_use'
     */
    public function getErrorCode(): string
    {
        return 'compliance_api_in_use';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): ComplianceAPIInUseErrorDetails
    {
        $details = Conversion::coerce(
            ComplianceAPIInUseErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof ComplianceAPIInUseErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
