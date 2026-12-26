<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The organization has more connectors than this endpoint can list or, with the `enabled` filter, more connector tool restrictions than it can filter by, and retrying will not help. The message says whether listing without `enabled` will.
 *
 * @phpstan-type TooManyConnectorsErrorDetailsShape = array{
 *   errorCode: 'too_many_connectors'
 * }
 */
final class TooManyConnectorsErrorDetails implements BaseModel
{
    /** @use SdkModel<TooManyConnectorsErrorDetailsShape> */
    use SdkModel;

    /** @var 'too_many_connectors' $errorCode */
    #[Required('error_code', type: new ConstantOf('too_many_connectors'))]
    public string $errorCode = 'too_many_connectors';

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
     * @param 'too_many_connectors' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
