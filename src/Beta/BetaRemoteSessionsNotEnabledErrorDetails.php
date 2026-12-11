<?php

declare(strict_types=1);

namespace Anthropic\Beta;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Remote sessions are not enabled for the organization.
 *
 * @phpstan-type BetaRemoteSessionsNotEnabledErrorDetailsShape = array{
 *   errorCode: 'remote_sessions_not_enabled'
 * }
 */
final class BetaRemoteSessionsNotEnabledErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaRemoteSessionsNotEnabledErrorDetailsShape> */
    use SdkModel;

    /** @var 'remote_sessions_not_enabled' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('remote_sessions_not_enabled'),
    )]
    public string $errorCode = 'remote_sessions_not_enabled';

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
     * @param 'remote_sessions_not_enabled' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
