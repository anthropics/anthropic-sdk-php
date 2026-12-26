<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Two elements of `ip_ranges` are the same network.
 *
 * @phpstan-type IPAllowlistDuplicateRangeErrorDetailsShape = array{
 *   errorCode: 'ip_allowlist_duplicate_range', ipRange: string
 * }
 */
final class IPAllowlistDuplicateRangeErrorDetails implements BaseModel
{
    /** @use SdkModel<IPAllowlistDuplicateRangeErrorDetailsShape> */
    use SdkModel;

    /** @var 'ip_allowlist_duplicate_range' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('ip_allowlist_duplicate_range'),
    )]
    public string $errorCode = 'ip_allowlist_duplicate_range';

    /**
     * The network, normalized.
     */
    #[Required('ip_range')]
    public string $ipRange;

    /**
     * `new IPAllowlistDuplicateRangeErrorDetails()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IPAllowlistDuplicateRangeErrorDetails::with(ipRange: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IPAllowlistDuplicateRangeErrorDetails())->withIPRange(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(string $ipRange): self
    {
        $self = new self;

        $self['ipRange'] = $ipRange;

        return $self;
    }

    /**
     * @param 'ip_allowlist_duplicate_range' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }

    /**
     * The network, normalized.
     */
    public function withIPRange(string $ipRange): self
    {
        $self = clone $this;
        $self['ipRange'] = $ipRange;

        return $self;
    }
}
