<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * An admin of the organization has turned off MCP servers in the Console, so the request cannot use `mcp_servers`.
 *
 * @phpstan-type BetaOrganizationMCPServersDisabledErrorDetailsShape = array{
 *   errorCode: 'organization_mcp_servers_disabled'
 * }
 */
final class BetaOrganizationMCPServersDisabledErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaOrganizationMCPServersDisabledErrorDetailsShape> */
    use SdkModel;

    /** @var 'organization_mcp_servers_disabled' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('organization_mcp_servers_disabled'),
    )]
    public string $errorCode = 'organization_mcp_servers_disabled';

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
     * @param 'organization_mcp_servers_disabled' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
