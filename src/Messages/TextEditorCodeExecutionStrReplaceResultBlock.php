<?php

declare(strict_types=1);

namespace Anthropic\Messages;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-type TextEditorCodeExecutionStrReplaceResultBlockShape = array{
 *   lines: list<string>|null,
 *   newLines: int|null,
 *   newStart: int|null,
 *   oldLines: int|null,
 *   oldStart: int|null,
 *   type: 'text_editor_code_execution_str_replace_result',
 * }
 */
final class TextEditorCodeExecutionStrReplaceResultBlock implements BaseModel
{
    /** @use SdkModel<TextEditorCodeExecutionStrReplaceResultBlockShape> */
    use SdkModel;

    /** @var 'text_editor_code_execution_str_replace_result' $type */
    #[Required(
        type: new ConstantOf('text_editor_code_execution_str_replace_result')
    )]
    public string $type = 'text_editor_code_execution_str_replace_result';

    /** @var list<string>|null $lines */
    #[Required(list: 'string')]
    public ?array $lines;

    #[Required('new_lines')]
    public ?int $newLines;

    #[Required('new_start')]
    public ?int $newStart;

    #[Required('old_lines')]
    public ?int $oldLines;

    #[Required('old_start')]
    public ?int $oldStart;

    /**
     * `new TextEditorCodeExecutionStrReplaceResultBlock()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * TextEditorCodeExecutionStrReplaceResultBlock::with(
     *   lines: ...,
     *   newLines: ...,
     *   newStart: ...,
     *   oldLines: ...,
     *   oldStart: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new TextEditorCodeExecutionStrReplaceResultBlock())
     *   ->withLines(...)
     *   ->withNewLines(...)
     *   ->withNewStart(...)
     *   ->withOldLines(...)
     *   ->withOldStart(...)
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
     * @param list<string>|null $lines
     */
    public static function with(
        ?array $lines,
        ?int $newLines,
        ?int $newStart,
        ?int $oldLines,
        ?int $oldStart,
    ): self {
        $self = new self;

        $self['lines'] = $lines;
        $self['newLines'] = $newLines;
        $self['newStart'] = $newStart;
        $self['oldLines'] = $oldLines;
        $self['oldStart'] = $oldStart;

        return $self;
    }

    /**
     * @param list<string>|null $lines
     */
    public function withLines(?array $lines): self
    {
        $self = clone $this;
        $self['lines'] = $lines;

        return $self;
    }

    public function withNewLines(?int $newLines): self
    {
        $self = clone $this;
        $self['newLines'] = $newLines;

        return $self;
    }

    public function withNewStart(?int $newStart): self
    {
        $self = clone $this;
        $self['newStart'] = $newStart;

        return $self;
    }

    public function withOldLines(?int $oldLines): self
    {
        $self = clone $this;
        $self['oldLines'] = $oldLines;

        return $self;
    }

    public function withOldStart(?int $oldStart): self
    {
        $self = clone $this;
        $self['oldStart'] = $oldStart;

        return $self;
    }

    /**
     * @param 'text_editor_code_execution_str_replace_result' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
