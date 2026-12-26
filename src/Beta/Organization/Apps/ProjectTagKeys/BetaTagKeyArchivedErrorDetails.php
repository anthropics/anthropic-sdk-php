<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Apps\ProjectTagKeys;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The tag key is archived. Values cannot be added to it, and a project's value for it can only be removed or sent back unchanged.
 *
 * @phpstan-type BetaTagKeyArchivedErrorDetailsShape = array{
 *   errorCode: 'tag_key_archived'
 * }
 */
final class BetaTagKeyArchivedErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaTagKeyArchivedErrorDetailsShape> */
    use SdkModel;

    /** @var 'tag_key_archived' $errorCode */
    #[Required('error_code', type: new ConstantOf('tag_key_archived'))]
    public string $errorCode = 'tag_key_archived';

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
     * @param 'tag_key_archived' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
