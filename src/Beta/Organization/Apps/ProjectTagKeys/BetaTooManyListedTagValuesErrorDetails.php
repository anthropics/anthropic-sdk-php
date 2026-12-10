<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Apps\ProjectTagKeys;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The tag key already has the maximum number of active values on its list. Archive values in claude.ai's settings first.
 *
 * @phpstan-type BetaTooManyListedTagValuesErrorDetailsShape = array{
 *   errorCode: 'too_many_listed_tag_values'
 * }
 */
final class BetaTooManyListedTagValuesErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaTooManyListedTagValuesErrorDetailsShape> */
    use SdkModel;

    /** @var 'too_many_listed_tag_values' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('too_many_listed_tag_values'),
    )]
    public string $errorCode = 'too_many_listed_tag_values';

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
     * @param 'too_many_listed_tag_values' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
