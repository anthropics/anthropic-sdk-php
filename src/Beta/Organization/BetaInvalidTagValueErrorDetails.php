<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A tag value is not a string of 1 to 256 characters with no leading or trailing whitespace, no `anthropic:` prefix in any letter case, and no control, line-break, invisible or blank-looking characters. A project's tags also take `null`, which removes a key's value.
 *
 * @phpstan-type BetaInvalidTagValueErrorDetailsShape = array{
 *   errorCode: 'invalid_tag_value'
 * }
 */
final class BetaInvalidTagValueErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaInvalidTagValueErrorDetailsShape> */
    use SdkModel;

    /** @var 'invalid_tag_value' $errorCode */
    #[Required('error_code', type: new ConstantOf('invalid_tag_value'))]
    public string $errorCode = 'invalid_tag_value';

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
     * @param 'invalid_tag_value' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
