<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Beta\Sessions\Events\ManagedAgentsBase64DocumentSource;
use Anthropic\Beta\Sessions\Events\ManagedAgentsPlainTextDocumentSource;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Document content, specified directly as base64 data or as text. Amazon Bedrock does not take a document by URL or by file ID. A base64 document must be a PDF, with `media_type` set to `application/pdf`.
 *
 * @phpstan-import-type BetaManagedAgentsBedrockDocumentSourceShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockDocumentSource
 * @phpstan-import-type BetaManagedAgentsBedrockDocumentSourceVariants from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockDocumentSource
 *
 * @phpstan-type BetaManagedAgentsBedrockDocumentBlockShape = array{
 *   source: BetaManagedAgentsBedrockDocumentSourceShape,
 *   type: 'document',
 *   context?: string|null,
 *   title?: string|null,
 * }
 */
final class BetaManagedAgentsBedrockDocumentBlock implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsBedrockDocumentBlockShape> */
    use SdkModel;

    /** @var 'document' $type */
    #[Required(type: new ConstantOf('document'))]
    public string $type = 'document';

    /**
     * The source of the document data.
     *
     * @var BetaManagedAgentsBedrockDocumentSourceVariants $source
     */
    #[Required(union: BetaManagedAgentsBedrockDocumentSource::class)]
    public ManagedAgentsBase64DocumentSource|ManagedAgentsPlainTextDocumentSource $source;

    /**
     * Additional context about the document for the model.
     */
    #[Optional(nullable: true)]
    public ?string $context;

    /**
     * The title of the document.
     */
    #[Optional(nullable: true)]
    public ?string $title;

    /**
     * `new BetaManagedAgentsBedrockDocumentBlock()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaManagedAgentsBedrockDocumentBlock::with(source: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaManagedAgentsBedrockDocumentBlock())->withSource(...)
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
     *
     * @param BetaManagedAgentsBedrockDocumentSourceShape $source
     */
    public static function with(
        ManagedAgentsBase64DocumentSource|array|ManagedAgentsPlainTextDocumentSource $source,
        ?string $context = null,
        ?string $title = null,
    ): self {
        $self = new self;

        $self['source'] = $source;

        null !== $context && $self['context'] = $context;
        null !== $title && $self['title'] = $title;

        return $self;
    }

    /**
     * The source of the document data.
     *
     * @param BetaManagedAgentsBedrockDocumentSourceShape $source
     */
    public function withSource(
        ManagedAgentsBase64DocumentSource|array|ManagedAgentsPlainTextDocumentSource $source,
    ): self {
        $self = clone $this;
        $self['source'] = $source;

        return $self;
    }

    /**
     * @param 'document' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * Additional context about the document for the model.
     */
    public function withContext(?string $context): self
    {
        $self = clone $this;
        $self['context'] = $context;

        return $self;
    }

    /**
     * The title of the document.
     */
    public function withTitle(?string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }
}
