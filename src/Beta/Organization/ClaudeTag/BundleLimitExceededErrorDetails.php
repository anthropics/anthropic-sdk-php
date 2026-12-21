<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The organization has reached the limit on Bundles.
 *
 * @phpstan-type BundleLimitExceededErrorDetailsShape = array{
 *   errorCode: 'bundle_limit_exceeded'
 * }
 */
final class BundleLimitExceededErrorDetails implements BaseModel
{
    /** @use SdkModel<BundleLimitExceededErrorDetailsShape> */
    use SdkModel;

    /** @var 'bundle_limit_exceeded' $errorCode */
    #[Required('error_code', type: new ConstantOf('bundle_limit_exceeded'))]
    public string $errorCode = 'bundle_limit_exceeded';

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
     * @param 'bundle_limit_exceeded' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
