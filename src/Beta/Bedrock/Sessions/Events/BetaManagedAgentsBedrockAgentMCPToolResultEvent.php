<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockAgentMCPToolResultEvent\Content;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Event representing the result of an MCP tool execution.
 *
 * @phpstan-import-type ContentShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockAgentMCPToolResultEvent\Content
 * @phpstan-import-type ContentVariants from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockAgentMCPToolResultEvent\Content
 *
 * @phpstan-type BetaManagedAgentsBedrockAgentMCPToolResultEventShape = array{
 *   id: string,
 *   content: list<ContentShape>,
 *   isError: bool,
 *   mcpToolUseID: string,
 *   processedAt: \DateTimeInterface|null,
 *   type: 'agent.mcp_tool_result',
 * }
 */
final class BetaManagedAgentsBedrockAgentMCPToolResultEvent implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsBedrockAgentMCPToolResultEventShape> */
    use SdkModel;

    /** @var 'agent.mcp_tool_result' $type */
    #[Required(type: new ConstantOf('agent.mcp_tool_result'))]
    public string $type = 'agent.mcp_tool_result';

    /**
     * Unique identifier for this event.
     */
    #[Required]
    public string $id;

    /**
     * The result content returned by the tool.
     *
     * @var list<ContentVariants> $content
     */
    #[Required(list: Content::class)]
    public array $content;

    /**
     * Whether the tool execution resulted in an error.
     */
    #[Required('is_error')]
    public bool $isError;

    /**
     * The id of the `agent.mcp_tool_use` event this result corresponds to.
     */
    #[Required('mcp_tool_use_id')]
    public string $mcpToolUseID;

    /**
     * Timestamp when this event was processed. Null while the result is queued.
     */
    #[Required('processed_at')]
    public ?\DateTimeInterface $processedAt;

    /**
     * `new BetaManagedAgentsBedrockAgentMCPToolResultEvent()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaManagedAgentsBedrockAgentMCPToolResultEvent::with(
     *   id: ...,
     *   content: ...,
     *   isError: ...,
     *   mcpToolUseID: ...,
     *   processedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaManagedAgentsBedrockAgentMCPToolResultEvent())
     *   ->withID(...)
     *   ->withContent(...)
     *   ->withIsError(...)
     *   ->withMCPToolUseID(...)
     *   ->withProcessedAt(...)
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
     * @param list<ContentShape> $content
     */
    public static function with(
        string $id,
        array $content,
        bool $isError,
        string $mcpToolUseID,
        ?\DateTimeInterface $processedAt,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['content'] = $content;
        $self['isError'] = $isError;
        $self['mcpToolUseID'] = $mcpToolUseID;
        $self['processedAt'] = $processedAt;

        return $self;
    }

    /**
     * Unique identifier for this event.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * The result content returned by the tool.
     *
     * @param list<ContentShape> $content
     */
    public function withContent(array $content): self
    {
        $self = clone $this;
        $self['content'] = $content;

        return $self;
    }

    /**
     * Whether the tool execution resulted in an error.
     */
    public function withIsError(bool $isError): self
    {
        $self = clone $this;
        $self['isError'] = $isError;

        return $self;
    }

    /**
     * The id of the `agent.mcp_tool_use` event this result corresponds to.
     */
    public function withMCPToolUseID(string $mcpToolUseID): self
    {
        $self = clone $this;
        $self['mcpToolUseID'] = $mcpToolUseID;

        return $self;
    }

    /**
     * Timestamp when this event was processed. Null while the result is queued.
     */
    public function withProcessedAt(?\DateTimeInterface $processedAt): self
    {
        $self = clone $this;
        $self['processedAt'] = $processedAt;

        return $self;
    }

    /**
     * @param 'agent.mcp_tool_result' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
