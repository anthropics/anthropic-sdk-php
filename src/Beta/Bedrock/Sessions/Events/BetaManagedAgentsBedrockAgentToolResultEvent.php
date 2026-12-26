<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockAgentToolResultEvent\Content;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The result of a tool call that the service ran or ended itself, such as a memory tool call, or a built-in tool call that was interrupted or denied. A call that goes to the sandbox normally gets a `user.tool_result` event instead, even when the sandbox does not start or stops answering. Clients cannot send either event.
 *
 * @phpstan-import-type ContentShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockAgentToolResultEvent\Content
 * @phpstan-import-type ContentVariants from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockAgentToolResultEvent\Content
 *
 * @phpstan-type BetaManagedAgentsBedrockAgentToolResultEventShape = array{
 *   id: string,
 *   content: list<ContentShape>,
 *   isError: bool,
 *   processedAt: \DateTimeInterface|null,
 *   toolUseID: string,
 *   type: 'agent.tool_result',
 * }
 */
final class BetaManagedAgentsBedrockAgentToolResultEvent implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsBedrockAgentToolResultEventShape> */
    use SdkModel;

    /** @var 'agent.tool_result' $type */
    #[Required(type: new ConstantOf('agent.tool_result'))]
    public string $type = 'agent.tool_result';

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
     * Timestamp when this event was processed. Null while the result is queued.
     */
    #[Required('processed_at')]
    public ?\DateTimeInterface $processedAt;

    /**
     * The id of the `agent.tool_use` event this result corresponds to.
     */
    #[Required('tool_use_id')]
    public string $toolUseID;

    /**
     * `new BetaManagedAgentsBedrockAgentToolResultEvent()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaManagedAgentsBedrockAgentToolResultEvent::with(
     *   id: ...,
     *   content: ...,
     *   isError: ...,
     *   processedAt: ...,
     *   toolUseID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaManagedAgentsBedrockAgentToolResultEvent())
     *   ->withID(...)
     *   ->withContent(...)
     *   ->withIsError(...)
     *   ->withProcessedAt(...)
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
     *
     * @param list<ContentShape> $content
     */
    public static function with(
        string $id,
        array $content,
        bool $isError,
        ?\DateTimeInterface $processedAt,
        string $toolUseID,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['content'] = $content;
        $self['isError'] = $isError;
        $self['processedAt'] = $processedAt;
        $self['toolUseID'] = $toolUseID;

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
     * Timestamp when this event was processed. Null while the result is queued.
     */
    public function withProcessedAt(?\DateTimeInterface $processedAt): self
    {
        $self = clone $this;
        $self['processedAt'] = $processedAt;

        return $self;
    }

    /**
     * The id of the `agent.tool_use` event this result corresponds to.
     */
    public function withToolUseID(string $toolUseID): self
    {
        $self = clone $this;
        $self['toolUseID'] = $toolUseID;

        return $self;
    }

    /**
     * @param 'agent.tool_result' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
