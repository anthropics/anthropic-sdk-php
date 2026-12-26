<?php

declare(strict_types=1);

namespace Anthropic;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * An admin of the organization has turned off URL sources in the Console, so the request cannot give an image or document by URL.
 *
 * @phpstan-type OrganizationMediaURLsDisabledErrorDetailsShape = array{
 *   errorCode: 'organization_media_urls_disabled'
 * }
 */
final class OrganizationMediaURLsDisabledErrorDetails implements BaseModel
{
    /** @use SdkModel<OrganizationMediaURLsDisabledErrorDetailsShape> */
    use SdkModel;

    /** @var 'organization_media_urls_disabled' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('organization_media_urls_disabled'),
    )]
    public string $errorCode = 'organization_media_urls_disabled';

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
     * @param 'organization_media_urls_disabled' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
