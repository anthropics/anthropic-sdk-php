<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The Bundle Domain is read-only.
 *
 * @phpstan-type DomainReadOnlyErrorDetailsShape = array{
 *   errorCode: 'domain_read_only'
 * }
 */
final class DomainReadOnlyErrorDetails implements BaseModel
{
    /** @use SdkModel<DomainReadOnlyErrorDetailsShape> */
    use SdkModel;

    /** @var 'domain_read_only' $errorCode */
    #[Required('error_code', type: new ConstantOf('domain_read_only'))]
    public string $errorCode = 'domain_read_only';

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
     * @param 'domain_read_only' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
