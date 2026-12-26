<?php

declare(strict_types=1);

namespace Anthropic\Organization\ComplianceSettings;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The Compliance API can't be disabled because the organization has a feature that requires it. The error message says which feature. For help, contact Anthropic support.
 *
 * @phpstan-type ComplianceAPIInUseErrorDetailsShape = array{
 *   errorCode: 'compliance_api_in_use'
 * }
 */
final class ComplianceAPIInUseErrorDetails implements BaseModel
{
    /** @use SdkModel<ComplianceAPIInUseErrorDetailsShape> */
    use SdkModel;

    /** @var 'compliance_api_in_use' $errorCode */
    #[Required('error_code', type: new ConstantOf('compliance_api_in_use'))]
    public string $errorCode = 'compliance_api_in_use';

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
     * @param 'compliance_api_in_use' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
