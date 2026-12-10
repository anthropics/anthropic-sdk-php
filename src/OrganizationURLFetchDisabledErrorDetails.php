<?php

declare(strict_types=1);

namespace Anthropic;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Anthropic has turned off URL image and document sources, the `web_fetch` tool and `mcp_servers` for the organization, so the request cannot use them.
 *
 * @phpstan-type OrganizationURLFetchDisabledErrorDetailsShape = array{
 *   errorCode: 'organization_url_fetch_disabled'
 * }
 */
final class OrganizationURLFetchDisabledErrorDetails implements BaseModel
{
    /** @use SdkModel<OrganizationURLFetchDisabledErrorDetailsShape> */
    use SdkModel;

    /** @var 'organization_url_fetch_disabled' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('organization_url_fetch_disabled'),
    )]
    public string $errorCode = 'organization_url_fetch_disabled';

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
     * @param 'organization_url_fetch_disabled' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
