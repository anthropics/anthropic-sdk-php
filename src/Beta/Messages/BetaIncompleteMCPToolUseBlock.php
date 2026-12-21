<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-type BetaIncompleteMCPToolUseBlockShape = array{
 *   name: string,
 *   partialJSON: string,
 *   serverName: string,
 *   toolUseID: string,
 *   type: 'incomplete_mcp_tool_use',
 * }
 */
final class BetaIncompleteMCPToolUseBlock implements BaseModel
{
    /** @use SdkModel<BetaIncompleteMCPToolUseBlockShape> */
    use SdkModel;

    /** @var 'incomplete_mcp_tool_use' $type */
    #[Required(type: new ConstantOf('incomplete_mcp_tool_use'))]
    public string $type = 'incomplete_mcp_tool_use';

    #[Required]
    public string $name;

    /**
     * The input so far. It can be empty, and it can be invalid JSON.
     */
    #[Required('partial_json')]
    public string $partialJSON;

    #[Required('server_name')]
    public string $serverName;

    #[Required('tool_use_id')]
    public string $toolUseID;

    /**
     * `new BetaIncompleteMCPToolUseBlock()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaIncompleteMCPToolUseBlock::with(
     *   name: ...,
     *   partialJSON: ...,
     *   serverName: ...,
     *   toolUseID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaIncompleteMCPToolUseBlock())
     *   ->withName(...)
     *   ->withPartialJSON(...)
     *   ->withServerName(...)
     *   ->withToolUseID(...)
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
    public static function with(
        string $name,
        string $partialJSON,
        string $serverName,
        string $toolUseID,
    ): self {
        $self = new self;

        $self['name'] = $name;
        $self['partialJSON'] = $partialJSON;
        $self['serverName'] = $serverName;
        $self['toolUseID'] = $toolUseID;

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

    public function withServerName(string $serverName): self
    {
        $self = clone $this;
        $self['serverName'] = $serverName;

        return $self;
    }

    public function withToolUseID(string $toolUseID): self
    {
        $self = clone $this;
        $self['toolUseID'] = $toolUseID;

        return $self;
    }

    /**
     * @param 'incomplete_mcp_tool_use' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
