<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The update adds an entry, and the request or the Bundle would hold more than the limit.
 *
 * @phpstan-type RepositoryLimitExceededErrorDetailsShape = array{
 *   errorCode: 'repository_limit_exceeded'
 * }
 */
final class RepositoryLimitExceededErrorDetails implements BaseModel
{
    /** @use SdkModel<RepositoryLimitExceededErrorDetailsShape> */
    use SdkModel;

    /** @var 'repository_limit_exceeded' $errorCode */
    #[Required('error_code', type: new ConstantOf('repository_limit_exceeded'))]
    public string $errorCode = 'repository_limit_exceeded';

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
     * @param 'repository_limit_exceeded' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
