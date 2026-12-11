<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The list has changed since `ip_ranges_version` was read, so nothing was saved. Read the list again.
 *
 * @phpstan-type IPAllowlistVersionMismatchErrorDetailsShape = array{
 *   errorCode: 'ip_allowlist_version_mismatch'
 * }
 */
final class IPAllowlistVersionMismatchErrorDetails implements BaseModel
{
    /** @use SdkModel<IPAllowlistVersionMismatchErrorDetailsShape> */
    use SdkModel;

    /** @var 'ip_allowlist_version_mismatch' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('ip_allowlist_version_mismatch'),
    )]
    public string $errorCode = 'ip_allowlist_version_mismatch';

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
     * @param 'ip_allowlist_version_mismatch' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
