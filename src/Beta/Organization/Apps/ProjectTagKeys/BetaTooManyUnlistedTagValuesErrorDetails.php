<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Apps\ProjectTagKeys;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The tag key accepts any value and has reached its limit of different values that are not on its list. Use a value it has had before, use another tag key, or have an owner switch it to a list in claude.ai's settings and add the value to the list.
 *
 * @phpstan-type BetaTooManyUnlistedTagValuesErrorDetailsShape = array{
 *   errorCode: 'too_many_unlisted_tag_values'
 * }
 */
final class BetaTooManyUnlistedTagValuesErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaTooManyUnlistedTagValuesErrorDetailsShape> */
    use SdkModel;

    /** @var 'too_many_unlisted_tag_values' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('too_many_unlisted_tag_values'),
    )]
    public string $errorCode = 'too_many_unlisted_tag_values';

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
     * @param 'too_many_unlisted_tag_values' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
