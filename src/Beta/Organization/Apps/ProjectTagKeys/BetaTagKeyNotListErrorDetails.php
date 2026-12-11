<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Apps\ProjectTagKeys;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The tag key accepts any value, so this API does not list its values or add values to it. An owner can switch it to a list in claude.ai's settings.
 *
 * @phpstan-type BetaTagKeyNotListErrorDetailsShape = array{
 *   errorCode: 'tag_key_not_list'
 * }
 */
final class BetaTagKeyNotListErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaTagKeyNotListErrorDetailsShape> */
    use SdkModel;

    /** @var 'tag_key_not_list' $errorCode */
    #[Required('error_code', type: new ConstantOf('tag_key_not_list'))]
    public string $errorCode = 'tag_key_not_list';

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
     * @param 'tag_key_not_list' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
