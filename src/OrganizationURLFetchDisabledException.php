<?php

declare(strict_types=1);

namespace Anthropic;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * Anthropic has turned off URL image and document sources, the `web_fetch` tool and `mcp_servers` for the organization, so the request cannot use them.
 */
final class OrganizationURLFetchDisabledException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Organization URL Fetch Disabled Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'organization_url_fetch_disabled'
     */
    public function getErrorCode(): string
    {
        return 'organization_url_fetch_disabled';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): OrganizationURLFetchDisabledErrorDetails
    {
        $details = Conversion::coerce(
            OrganizationURLFetchDisabledErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof OrganizationURLFetchDisabledErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
