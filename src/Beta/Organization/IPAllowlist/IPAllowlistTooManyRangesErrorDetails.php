<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The list would grow past the most ranges it can hold.
 *
 * @phpstan-type IPAllowlistTooManyRangesErrorDetailsShape = array{
 *   errorCode: 'ip_allowlist_too_many_ranges', maxRanges: int
 * }
 */
final class IPAllowlistTooManyRangesErrorDetails implements BaseModel
{
    /** @use SdkModel<IPAllowlistTooManyRangesErrorDetailsShape> */
    use SdkModel;

    /** @var 'ip_allowlist_too_many_ranges' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('ip_allowlist_too_many_ranges'),
    )]
    public string $errorCode = 'ip_allowlist_too_many_ranges';

    /**
     * The most ranges the list can hold.
     */
    #[Required('max_ranges')]
    public int $maxRanges;

    /**
     * `new IPAllowlistTooManyRangesErrorDetails()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IPAllowlistTooManyRangesErrorDetails::with(maxRanges: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IPAllowlistTooManyRangesErrorDetails())->withMaxRanges(...)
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
    public static function with(int $maxRanges): self
    {
        $self = new self;

        $self['maxRanges'] = $maxRanges;

        return $self;
    }

    /**
     * @param 'ip_allowlist_too_many_ranges' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }

    /**
     * The most ranges the list can hold.
     */
    public function withMaxRanges(int $maxRanges): self
    {
        $self = clone $this;
        $self['maxRanges'] = $maxRanges;

        return $self;
    }
}
