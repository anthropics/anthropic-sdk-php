<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The list is enforced, and the new list leaves out the address the request came from.
 *
 * @phpstan-type IPAllowlistWouldLockOutErrorDetailsShape = array{
 *   currentIP: string, errorCode: 'ip_allowlist_would_lock_out'
 * }
 */
final class IPAllowlistWouldLockOutErrorDetails implements BaseModel
{
    /** @use SdkModel<IPAllowlistWouldLockOutErrorDetailsShape> */
    use SdkModel;

    /** @var 'ip_allowlist_would_lock_out' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('ip_allowlist_would_lock_out'),
    )]
    public string $errorCode = 'ip_allowlist_would_lock_out';

    /**
     * The address the request came from.
     */
    #[Required('current_ip')]
    public string $currentIP;

    /**
     * `new IPAllowlistWouldLockOutErrorDetails()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * IPAllowlistWouldLockOutErrorDetails::with(currentIP: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new IPAllowlistWouldLockOutErrorDetails())->withCurrentIP(...)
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
    public static function with(string $currentIP): self
    {
        $self = new self;

        $self['currentIP'] = $currentIP;

        return $self;
    }

    /**
     * The address the request came from.
     */
    public function withCurrentIP(string $currentIP): self
    {
        $self = clone $this;
        $self['currentIP'] = $currentIP;

        return $self;
    }

    /**
     * @param 'ip_allowlist_would_lock_out' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
