<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The requested page of the report has more usage than one page can hold. Send a lower `limit` and page through the rest.
 *
 * @phpstan-type BetaReportPageTooLargeErrorDetailsShape = array{
 *   errorCode: 'report_page_too_large'
 * }
 */
final class BetaReportPageTooLargeErrorDetails implements BaseModel
{
    /** @use SdkModel<BetaReportPageTooLargeErrorDetailsShape> */
    use SdkModel;

    /** @var 'report_page_too_large' $errorCode */
    #[Required('error_code', type: new ConstantOf('report_page_too_large'))]
    public string $errorCode = 'report_page_too_large';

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
     * @param 'report_page_too_large' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
