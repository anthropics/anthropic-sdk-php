<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The list cannot be empty while it is enforced. Add a range, or turn enforcement off first.
 *
 * @phpstan-type IPAllowlistCannotRemoveLastRangeErrorDetailsShape = array{
 *   errorCode: 'ip_allowlist_cannot_remove_last_range'
 * }
 */
final class IPAllowlistCannotRemoveLastRangeErrorDetails implements BaseModel
{
    /** @use SdkModel<IPAllowlistCannotRemoveLastRangeErrorDetailsShape> */
    use SdkModel;

    /** @var 'ip_allowlist_cannot_remove_last_range' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('ip_allowlist_cannot_remove_last_range'),
    )]
    public string $errorCode = 'ip_allowlist_cannot_remove_last_range';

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
     * @param 'ip_allowlist_cannot_remove_last_range' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
