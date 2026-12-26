<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ConnectorRequestBlocks;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The members waiting on the connector were denied, but the Connector Request Block could not be recorded. Repeat the request to finish.
 *
 * @phpstan-type BlockNotRecordedErrorDetailsShape = array{
 *   errorCode: 'block_not_recorded'
 * }
 */
final class BlockNotRecordedErrorDetails implements BaseModel
{
    /** @use SdkModel<BlockNotRecordedErrorDetailsShape> */
    use SdkModel;

    /** @var 'block_not_recorded' $errorCode */
    #[Required('error_code', type: new ConstantOf('block_not_recorded'))]
    public string $errorCode = 'block_not_recorded';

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
     * @param 'block_not_recorded' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
