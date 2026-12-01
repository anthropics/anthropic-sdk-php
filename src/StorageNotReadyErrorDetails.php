<?php

declare(strict_types=1);

namespace Anthropic;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * This workspace isn't ready yet: it's still being connected to its storage. Try again in a few minutes.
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
