<?php

declare(strict_types=1);

namespace Anthropic\Messages;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The request's PDFs hold too much text, or its cited documents and web search results could be split into too many sentences. Send less text.
 *
 * @phpstan-type DocumentTextLimitExceededErrorDetailsShape = array{
 *   errorCode: 'document_text_limit_exceeded'
 * }
 */
final class DocumentTextLimitExceededErrorDetails implements BaseModel
{
    /** @use SdkModel<DocumentTextLimitExceededErrorDetailsShape> */
    use SdkModel;

    /** @var 'document_text_limit_exceeded' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('document_text_limit_exceeded'),
    )]
    public string $errorCode = 'document_text_limit_exceeded';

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
     * @param 'document_text_limit_exceeded' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
