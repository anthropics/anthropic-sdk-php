<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The request adds and removes more ranges than one request can. Make the change over several requests.
 *
 * @phpstan-type IPAllowlistTooManyChangesErrorDetailsShape = array{
 *   added: int,
 *   errorCode: 'ip_allowlist_too_many_changes',
 *   maxChanges: int,
 *   removed: int,
 * }
 */
final class IPAllowlistTooManyChangesErrorDetails implements BaseModel
{
    /** @use SdkModel<IPAllowlistTooManyChangesErrorDetailsShape> */
    use SdkModel;

    /** @var 'ip_allowlist_too_many_changes' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('ip_allowlist_too_many_changes'),
    )]
    public string $errorCode = 'ip_allowlist_too_many_changes';

    /**
     * The number of ranges the request adds.
     */
    #[Required]
    public int $added;

    /**
     * The most changes one request can make.
     */
    #[Required('max_changes')]
    public int $maxChanges;

    /**
     * The number of ranges the request removes.
     */
    #[Required]
    public int $removed;

    /**
     * `new IPAllowlistTooManyChangesErrorDetails()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IPAllowlistTooManyChangesErrorDetails::with(
     *   added: ...,
     *   maxChanges: ...,
     *   removed: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IPAllowlistTooManyChangesErrorDetails())
     *   ->withAdded(...)
     *   ->withMaxChanges(...)
     *   ->withRemoved(...)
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
    public static function with(int $added, int $maxChanges, int $removed): self
    {
        $self = new self;

        $self['added'] = $added;
        $self['maxChanges'] = $maxChanges;
        $self['removed'] = $removed;

        return $self;
    }

    /**
     * The number of ranges the request adds.
     */
    public function withAdded(int $added): self
    {
        $self = clone $this;
        $self['added'] = $added;

        return $self;
    }

    /**
     * @param 'ip_allowlist_too_many_changes' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }

    /**
     * The most changes one request can make.
     */
    public function withMaxChanges(int $maxChanges): self
    {
        $self = clone $this;
        $self['maxChanges'] = $maxChanges;

        return $self;
    }

    /**
     * The number of ranges the request removes.
     */
    public function withRemoved(int $removed): self
    {
        $self = clone $this;
        $self['removed'] = $removed;

        return $self;
    }
}
