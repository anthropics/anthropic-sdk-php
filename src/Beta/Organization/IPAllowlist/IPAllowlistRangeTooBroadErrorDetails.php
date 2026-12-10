<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A range the request adds is broader than the API accepts.
 *
 * @phpstan-type IPAllowlistRangeTooBroadErrorDetailsShape = array{
 *   errorCode: 'ip_allowlist_range_too_broad',
 *   ipRange: string,
 *   minPrefixLength: int,
 * }
 */
final class IPAllowlistRangeTooBroadErrorDetails implements BaseModel
{
    /** @use SdkModel<IPAllowlistRangeTooBroadErrorDetailsShape> */
    use SdkModel;

    /** @var 'ip_allowlist_range_too_broad' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('ip_allowlist_range_too_broad'),
    )]
    public string $errorCode = 'ip_allowlist_range_too_broad';

    /**
     * The range, normalized.
     */
    #[Required('ip_range')]
    public string $ipRange;

    /**
     * The shortest prefix accepted for the range's IP version.
     */
    #[Required('min_prefix_length')]
    public int $minPrefixLength;

    /**
     * `new IPAllowlistRangeTooBroadErrorDetails()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IPAllowlistRangeTooBroadErrorDetails::with(ipRange: ..., minPrefixLength: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IPAllowlistRangeTooBroadErrorDetails())
     *   ->withIPRange(...)
     *   ->withMinPrefixLength(...)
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
    public static function with(string $ipRange, int $minPrefixLength): self
    {
        $self = new self;

        $self['ipRange'] = $ipRange;
        $self['minPrefixLength'] = $minPrefixLength;

        return $self;
    }

    /**
     * @param 'ip_allowlist_range_too_broad' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }

    /**
     * The range, normalized.
     */
    public function withIPRange(string $ipRange): self
    {
        $self = clone $this;
        $self['ipRange'] = $ipRange;

        return $self;
    }

    /**
     * The shortest prefix accepted for the range's IP version.
     */
    public function withMinPrefixLength(int $minPrefixLength): self
    {
        $self = clone $this;
        $self['minPrefixLength'] = $minPrefixLength;

        return $self;
    }
}
