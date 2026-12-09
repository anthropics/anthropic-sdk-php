<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ConnectorRequestBlocks;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The connector was enabled and the Connector Request approved, but its Connector Request Block could not be removed. Repeat the request, or delete the block, to finish.
 *
 * @phpstan-type BlockNotRemovedErrorDetailsShape = array{
 *   errorCode: 'block_not_removed'
 * }
 */
final class BlockNotRemovedErrorDetails implements BaseModel
{
    /** @use SdkModel<BlockNotRemovedErrorDetailsShape> */
    use SdkModel;

    /** @var 'block_not_removed' $errorCode */
    #[Required('error_code', type: new ConstantOf('block_not_removed'))]
    public string $errorCode = 'block_not_removed';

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
     * @param 'block_not_removed' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
