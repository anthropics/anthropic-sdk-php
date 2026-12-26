<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A day in the report has usage in more groups than the report can return. The error message names the endpoint to use instead.
 *
 * @phpstan-type BetaTooManyReportGroupsErrorDetailsShape = array{
 *   errorCode: 'too_many_report_groups'
 * }
 */
final class BetaTooManyReportGroupsErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaTooManyReportGroupsErrorDetailsShape> */
    use SdkModel;

    /** @var 'too_many_report_groups' $errorCode */
    #[Required('error_code', type: new ConstantOf('too_many_report_groups'))]
    public string $errorCode = 'too_many_report_groups';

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
     * @param 'too_many_report_groups' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
