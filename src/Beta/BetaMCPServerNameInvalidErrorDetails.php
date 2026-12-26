<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The model does not accept the name of an MCP server that the request names, in `mcp_servers` or in an `mcp_tool_use` block. Rename the server everywhere the request names it, then retry.
 *
 * @phpstan-type BetaMCPServerNameInvalidErrorDetailsShape = array{
 *   errorCode: 'mcp_server_name_invalid'
 * }
 */
final class BetaMCPServerNameInvalidErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaMCPServerNameInvalidErrorDetailsShape> */
    use SdkModel;

    /** @var 'mcp_server_name_invalid' $errorCode */
    #[Required('error_code', type: new ConstantOf('mcp_server_name_invalid'))]
    public string $errorCode = 'mcp_server_name_invalid';

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(): self
    {
        return new self;
    }

    /**
     * @param 'mcp_server_name_invalid' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
