<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-import-type BetaToolUseCallerShape from \Anthropic\Beta\Messages\BetaToolUseCaller
 * @phpstan-import-type BetaToolUseCallerVariants from \Anthropic\Beta\Messages\BetaToolUseCaller
 *
 * @phpstan-type BetaIncompleteToolUseBlockShape = array{
 *   name: string,
 *   partialJSON: string,
 *   toolUseID: string,
 *   toolsetName: string|null,
 *   type: 'incomplete_tool_use',
 *   caller?: BetaToolUseCallerShape|null,
 * }
 */
final class BetaIncompleteToolUseBlock implements BaseModel
{
    /** @use SdkModel<BetaIncompleteToolUseBlockShape> */
    use SdkModel;

    /** @var 'incomplete_tool_use' $type */
    #[Required(type: new ConstantOf('incomplete_tool_use'))]
    public string $type = 'incomplete_tool_use';

    #[Required]
    public string $name;

    /**
     * The input so far. It can be empty, and it can be invalid JSON.
     */
    #[Required('partial_json')]
    public string $partialJSON;

    #[Required('tool_use_id')]
    public string $toolUseID;

    #[Required('toolset_name')]
    public ?string $toolsetName;

    /**
     * Which party invoked the tool call: the model directly, or a server tool on its behalf.
     *
     * @var BetaToolUseCallerVariants|null $caller
     */
    #[Optional(union: BetaToolUseCaller::class)]
    public BetaDirectCaller|BetaServerToolCaller|BetaServerToolCaller20260120|null $caller;

    /**
     * `new BetaIncompleteToolUseBlock()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaIncompleteToolUseBlock::with(
     *   name: ...,
     *   partialJSON: ...,
     *   toolUseID: ...,
     *   toolsetName: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaIncompleteToolUseBlock())
     *   ->withName(...)
     *   ->withPartialJSON(...)
     *   ->withToolUseID(...)
     *   ->withToolsetName(...)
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
     * @param BetaToolUseCallerShape|null $caller
     */
    public static function with(
        string $name,
        string $partialJSON,
        string $toolUseID,
        ?string $toolsetName,
        BetaDirectCaller|array|BetaServerToolCaller|BetaServerToolCaller20260120|null $caller = null,
    ): self {
        $self = new self;

        $self['name'] = $name;
        $self['partialJSON'] = $partialJSON;
        $self['toolUseID'] = $toolUseID;
        $self['toolsetName'] = $toolsetName;

        null !== $caller && $self['caller'] = $caller;

        return $self;
    }

    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * The input so far. It can be empty, and it can be invalid JSON.
     */
    public function withPartialJSON(string $partialJSON): self
    {
        $self = clone $this;
        $self['partialJSON'] = $partialJSON;

        return $self;
    }

    public function withToolUseID(string $toolUseID): self
    {
        $self = clone $this;
        $self['toolUseID'] = $toolUseID;

        return $self;
    }

    public function withToolsetName(?string $toolsetName): self
    {
        $self = clone $this;
        $self['toolsetName'] = $toolsetName;

        return $self;
    }

    /**
     * @param 'incomplete_tool_use' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * Which party invoked the tool call: the model directly, or a server tool on its behalf.
     *
     * @param BetaToolUseCallerShape $caller
     */
    public function withCaller(
        BetaDirectCaller|array|BetaServerToolCaller|BetaServerToolCaller20260120 $caller,
    ): self {
        $self = clone $this;
        $self['caller'] = $caller;

        return $self;
    }
}
