<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Apps\ProjectTagKeys;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The tag key accepts only its active listed values, or the value the project already has. Add the value to the list first; an archived value must be made active again in claude.ai's settings.
 *
 * @phpstan-type BetaTagValueNotOnListErrorDetailsShape = array{
 *   errorCode: 'tag_value_not_on_list'
 * }
 */
final class BetaTagValueNotOnListErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaTagValueNotOnListErrorDetailsShape> */
    use SdkModel;

    /** @var 'tag_value_not_on_list' $errorCode */
    #[Required('error_code', type: new ConstantOf('tag_value_not_on_list'))]
    public string $errorCode = 'tag_value_not_on_list';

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
     * @param 'tag_value_not_on_list' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
