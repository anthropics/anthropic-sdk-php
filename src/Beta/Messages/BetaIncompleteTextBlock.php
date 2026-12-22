<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-import-type BetaTextCitationShape from \Anthropic\Beta\Messages\BetaTextCitation
 * @phpstan-import-type BetaTextCitationVariants from \Anthropic\Beta\Messages\BetaTextCitation
 *
 * @phpstan-type BetaIncompleteTextBlockShape = array{
 *   citations: list<BetaTextCitationShape>|null,
 *   text: string,
 *   type: 'incomplete_text',
 * }
 */
final class BetaIncompleteTextBlock implements BaseModel
{
    /** @use SdkModel<BetaIncompleteTextBlockShape> */
    use SdkModel;

    /** @var 'incomplete_text' $type */
    #[Required(type: new ConstantOf('incomplete_text'))]
    public string $type = 'incomplete_text';

    /** @var list<BetaTextCitationVariants>|null $citations */
    #[Required(list: BetaTextCitation::class)]
    public ?array $citations;

    #[Required]
    public string $text;

    /**
     * `new BetaIncompleteTextBlock()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaIncompleteTextBlock::with(citations: ..., text: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaIncompleteTextBlock())->withCitations(...)->withText(...)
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
     * @param list<BetaTextCitationShape>|null $citations
     */
    public static function with(?array $citations, string $text): self
    {
        $self = new self;

        $self['citations'] = $citations;
        $self['text'] = $text;

        return $self;
    }

    /**
     * @param list<BetaTextCitationShape>|null $citations
     */
    public function withCitations(?array $citations): self
    {
        $self = clone $this;
        $self['citations'] = $citations;

        return $self;
    }

    public function withText(string $text): self
    {
        $self = clone $this;
        $self['text'] = $text;

        return $self;
    }

    /**
     * @param 'incomplete_text' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
