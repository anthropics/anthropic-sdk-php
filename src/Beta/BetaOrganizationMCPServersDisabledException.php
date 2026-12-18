<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\PermissionDeniedException;
use Anthropic\Core\Util;

/**
 * An admin of the organization has turned off MCP servers in the Console, so the request cannot use `mcp_servers`.
 */
final class BetaOrganizationMCPServersDisabledException extends PermissionDeniedException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta Organization MCP Servers Disabled Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'organization_mcp_servers_disabled'
     */
    public function getErrorCode(): string
    {
        return 'organization_mcp_servers_disabled';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaOrganizationMCPServersDisabledErrorDetails
    {
        $details = Conversion::coerce(
            BetaOrganizationMCPServersDisabledErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaOrganizationMCPServersDisabledErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
