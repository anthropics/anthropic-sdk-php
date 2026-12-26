<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The Bundle holds as many Bundle Domains as it can. Only a create returns this.
 *
 * @phpstan-type DomainLimitExceededErrorDetailsShape = array{
 *   errorCode: 'domain_limit_exceeded'
 * }
 */
final class DomainLimitExceededErrorDetails implements BaseModel
{
    /** @use SdkModel<DomainLimitExceededErrorDetailsShape> */
    use SdkModel;

    /** @var 'domain_limit_exceeded' $errorCode */
    #[Required('error_code', type: new ConstantOf('domain_limit_exceeded'))]
    public string $errorCode = 'domain_limit_exceeded';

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
     * @param 'domain_limit_exceeded' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
