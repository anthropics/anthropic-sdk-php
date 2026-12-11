<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Anthropic sets this organization's IP allowlist, so only Anthropic support can change it.
 *
 * @phpstan-type IPAllowlistChangesDisabledErrorDetailsShape = array{
 *   errorCode: 'ip_allowlist_changes_disabled'
 * }
 */
final class IPAllowlistChangesDisabledErrorDetails implements BaseModel
{
    /** @use SdkModel<IPAllowlistChangesDisabledErrorDetailsShape> */
    use SdkModel;

    /** @var 'ip_allowlist_changes_disabled' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('ip_allowlist_changes_disabled'),
    )]
    public string $errorCode = 'ip_allowlist_changes_disabled';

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
     * @param 'ip_allowlist_changes_disabled' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
