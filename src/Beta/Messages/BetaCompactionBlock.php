<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Beta\Messages\BetaCompactionBlock\ToolChange;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A summary that stands in for the messages it summarizes.
 *
 * A block that carries a `signature` (the compact-2026-09-04 beta) never has
 * null content. A block without a `signature` has null content when no
 * summary was produced. A block with null content can be sent back as
 * returned, and the server ignores it.
 *
 * @phpstan-import-type ToolChangeShape from \Anthropic\Beta\Messages\BetaCompactionBlock\ToolChange
 * @phpstan-import-type ToolChangeVariants from \Anthropic\Beta\Messages\BetaCompactionBlock\ToolChange
 *
 * @phpstan-type BetaCompactionBlockShape = array{
 *   content: string|null,
 *   encryptedContent: string|null,
 *   type: 'compaction',
 *   signature?: string|null,
 *   toolChanges?: list<ToolChangeShape>|null,
 * }
 */
final class BetaCompactionBlock implements BaseModel
{
    /** @use SdkModel<BetaCompactionBlockShape> */
    use SdkModel;

    /** @var 'compaction' $type */
    #[Required(type: new ConstantOf('compaction'))]
    public string $type = 'compaction';

    /**
     * The summary text, or null when no summary was produced. Never null on a block that carries a `signature`.
     */
    #[Required]
    public ?string $content;

    /**
     * Opaque metadata from prior compaction, to be round-tripped verbatim
     */
    #[Required('encrypted_content')]
    public ?string $encryptedContent;

    /**
     * Signature over the summary, to be sent back with the block verbatim
     */
    #[Optional(nullable: true)]
    public ?string $signature;

    /**
     * Under compact-2026-09-04, the `tool_addition` and `tool_removal` blocks that take the request's `tools` to the tool set in effect when the summarized messages end. Absent, never `[]`, when those messages held no tool block or the server did not record the changes. The request's `tools` then apply after the summary, and a caller that still needs the changes sends them itself in a `role: "system"` message after the block. Send the block back unchanged. `null` and `[]` sent back mean absent.
     *
     * @var list<ToolChangeVariants>|null $toolChanges
     */
    #[Optional('tool_changes', list: ToolChange::class, nullable: true)]
    public ?array $toolChanges;

    /**
     * `new BetaCompactionBlock()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaCompactionBlock::with(content: ..., encryptedContent: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaCompactionBlock())->withContent(...)->withEncryptedContent(...)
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
     * @param list<ToolChangeShape>|null $toolChanges
     */
    public static function with(
        ?string $content,
        ?string $encryptedContent,
        ?string $signature = null,
        ?array $toolChanges = null,
    ): self {
        $self = new self;

        $self['content'] = $content;
        $self['encryptedContent'] = $encryptedContent;

        null !== $signature && $self['signature'] = $signature;
        null !== $toolChanges && $self['toolChanges'] = $toolChanges;

        return $self;
    }

    /**
     * The summary text, or null when no summary was produced. Never null on a block that carries a `signature`.
     */
    public function withContent(?string $content): self
    {
        $self = clone $this;
        $self['content'] = $content;

        return $self;
    }

    /**
     * Opaque metadata from prior compaction, to be round-tripped verbatim
     */
    public function withEncryptedContent(?string $encryptedContent): self
    {
        $self = clone $this;
        $self['encryptedContent'] = $encryptedContent;

        return $self;
    }

    /**
     * @param 'compaction' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * Signature over the summary, to be sent back with the block verbatim
     */
    public function withSignature(?string $signature): self
    {
        $self = clone $this;
        $self['signature'] = $signature;

        return $self;
    }

    /**
     * Under compact-2026-09-04, the `tool_addition` and `tool_removal` blocks that take the request's `tools` to the tool set in effect when the summarized messages end. Absent, never `[]`, when those messages held no tool block or the server did not record the changes. The request's `tools` then apply after the summary, and a caller that still needs the changes sends them itself in a `role: "system"` message after the block. Send the block back unchanged. `null` and `[]` sent back mean absent.
     *
     * @param list<ToolChangeShape>|null $toolChanges
     */
    public function withToolChanges(?array $toolChanges): self
    {
        $self = clone $this;
        $self['toolChanges'] = $toolChanges;

        return $self;
    }
}
