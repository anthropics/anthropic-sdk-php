<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Another Bundle Domain of the Bundle has the same `match` and `action`.
 *
 * @phpstan-type DomainAlreadyExistsErrorDetailsShape = array{
 *   domainID: string, errorCode: 'domain_already_exists'
 * }
 */
final class DomainAlreadyExistsErrorDetails implements BaseModel
{
    /** @use SdkModel<DomainAlreadyExistsErrorDetailsShape> */
    use SdkModel;

    /** @var 'domain_already_exists' $errorCode */
    #[Required('error_code', type: new ConstantOf('domain_already_exists'))]
    public string $errorCode = 'domain_already_exists';

    /**
     * That Bundle Domain's identifier, starting with `apr_`.
     */
    #[Required('domain_id')]
    public string $domainID;

    /**
     * `new DomainAlreadyExistsErrorDetails()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DomainAlreadyExistsErrorDetails::with(domainID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DomainAlreadyExistsErrorDetails())->withDomainID(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(string $domainID): self
    {
        $self = new self;

        $self['domainID'] = $domainID;

        return $self;
    }

    /**
     * That Bundle Domain's identifier, starting with `apr_`.
     */
    public function withDomainID(string $domainID): self
    {
        $self = clone $this;
        $self['domainID'] = $domainID;

        return $self;
    }

    /**
     * @param 'domain_already_exists' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
