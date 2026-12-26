<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\IPAllowlist;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Other changes to the organization were in progress, so nothing was saved. Repeat the request.
 *
 * @phpstan-type IPAllowlistBusyErrorDetailsShape = array{
 *   errorCode: 'ip_allowlist_busy'
 * }
 */
final class IPAllowlistBusyErrorDetails implements BaseModel
{
    /** @use SdkModel<IPAllowlistBusyErrorDetailsShape> */
    use SdkModel;

    /** @var 'ip_allowlist_busy' $errorCode */
    #[Required('error_code', type: new ConstantOf('ip_allowlist_busy'))]
    public string $errorCode = 'ip_allowlist_busy';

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
     * @param 'ip_allowlist_busy' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
