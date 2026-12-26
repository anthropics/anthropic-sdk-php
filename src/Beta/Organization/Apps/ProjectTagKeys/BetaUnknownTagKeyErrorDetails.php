<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Apps\ProjectTagKeys;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A key in `tags` does not exactly match the name of one of the organization's tag keys (case-sensitive).
 *
 * @phpstan-type BetaUnknownTagKeyErrorDetailsShape = array{
 *   errorCode: 'unknown_tag_key'
 * }
 */
final class BetaUnknownTagKeyErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaUnknownTagKeyErrorDetailsShape> */
    use SdkModel;

    /** @var 'unknown_tag_key' $errorCode */
    #[Required('error_code', type: new ConstantOf('unknown_tag_key'))]
    public string $errorCode = 'unknown_tag_key';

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
     * @param 'unknown_tag_key' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
