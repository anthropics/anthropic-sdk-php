<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * The model does not accept the name of an MCP server that the request names, in `mcp_servers` or in an `mcp_tool_use` block. Rename the server everywhere the request names it, then retry.
 */
final class BetaMCPServerNameInvalidException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic Beta MCP Server Name Invalid Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'mcp_server_name_invalid'
     */
    public function getErrorCode(): string
    {
        return 'mcp_server_name_invalid';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): BetaMCPServerNameInvalidErrorDetails
    {
        $details = Conversion::coerce(
            BetaMCPServerNameInvalidErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof BetaMCPServerNameInvalidErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
