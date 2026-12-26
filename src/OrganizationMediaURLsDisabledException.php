<?php

declare(strict_types=1);

namespace Anthropic;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\PermissionDeniedException;
use Anthropic\Core\Util;

/**
 * An admin of the organization has turned off URL sources in the Console, so the request cannot give an image or document by URL.
 */
final class OrganizationMediaURLsDisabledException extends PermissionDeniedException
{
    /** @var string */
    protected const DESC = 'Anthropic Organization Media URLs Disabled Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'organization_media_urls_disabled'
     */
    public function getErrorCode(): string
    {
        return 'organization_media_urls_disabled';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): OrganizationMediaURLsDisabledErrorDetails
    {
        $details = Conversion::coerce(
            OrganizationMediaURLsDisabledErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof OrganizationMediaURLsDisabledErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
