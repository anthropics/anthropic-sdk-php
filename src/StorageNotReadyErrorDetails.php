<?php

declare(strict_types=1);

namespace Anthropic;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * This workspace's storage isn't ready. Try again in a minute. If it still isn't ready after 10 minutes, check its status under Storage destinations in the Claude Console, then contact your Anthropic account team.
 *
 * @phpstan-type StorageNotReadyErrorDetailsShape = array{
 *   errorCode: 'storage_not_ready'
 * }
 */
final class StorageNotReadyErrorDetails implements BaseModel
{
    /** @use SdkModel<StorageNotReadyErrorDetailsShape> */
    use SdkModel;

    /** @var 'storage_not_ready' $errorCode */
    #[Required('error_code', type: new ConstantOf('storage_not_ready'))]
    public string $errorCode = 'storage_not_ready';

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
     * @param 'storage_not_ready' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
