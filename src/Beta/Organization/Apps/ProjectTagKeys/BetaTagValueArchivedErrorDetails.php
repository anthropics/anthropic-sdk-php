<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Apps\ProjectTagKeys;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The tag key accepts any value except the archived values on its list, and this is one of them, so only a project that already has it can keep it. Use another value.
 *
 * @phpstan-type BetaTagValueArchivedErrorDetailsShape = array{
 *   errorCode: 'tag_value_archived'
 * }
 */
final class BetaTagValueArchivedErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaTagValueArchivedErrorDetailsShape> */
    use SdkModel;

    /** @var 'tag_value_archived' $errorCode */
    #[Required('error_code', type: new ConstantOf('tag_value_archived'))]
    public string $errorCode = 'tag_value_archived';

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
     * @param 'tag_value_archived' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
