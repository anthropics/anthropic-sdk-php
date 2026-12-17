<?php

declare(strict_types=1);

namespace Anthropic\Beta\Sessions\Events;

use Anthropic\Beta\Sessions\Events\ManagedAgentsAgentMCPSkillReadResultEvent\Content;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Event representing the result of reading one file of a skill from an MCP server.
 *
 * @phpstan-import-type ContentShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentMCPSkillReadResultEvent\Content
 * @phpstan-import-type ContentVariants from \Anthropic\Beta\Sessions\Events\ManagedAgentsAgentMCPSkillReadResultEvent\Content
 *
 * @phpstan-type ManagedAgentsAgentMCPSkillReadResultEventShape = array{
 *   id: string,
 *   content: list<ContentShape>,
 *   isError: bool,
 *   mcpSkillReadID: string,
 *   processedAt: \DateTimeInterface,
 *   type: 'agent.mcp_skill_read_result',
 * }
 */
final class ManagedAgentsAgentMCPSkillReadResultEvent implements BaseModel
{
    /** @use SdkModel<ManagedAgentsAgentMCPSkillReadResultEventShape> */
    use SdkModel;

    /** @var 'agent.mcp_skill_read_result' $type */
    #[Required(type: new ConstantOf('agent.mcp_skill_read_result'))]
    public string $type = 'agent.mcp_skill_read_result';

    /**
     * Unique identifier for this event.
     */
    #[Required]
    public string $id;

    /**
     * What the model received from the read, or why the read failed or was denied.
     *
     * @var list<ContentVariants> $content
     */
    #[Required(list: Content::class)]
    public array $content;

    /**
     * True if the read failed or was denied.
     */
    #[Required('is_error')]
    public bool $isError;

    /**
     * The id of the `agent.mcp_skill_read` event this result corresponds to.
     */
    #[Required('mcp_skill_read_id')]
    public string $mcpSkillReadID;

    /**
     * Timestamp when this event was processed.
     */
    #[Required('processed_at')]
    public \DateTimeInterface $processedAt;

    /**
     * `new ManagedAgentsAgentMCPSkillReadResultEvent()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsAgentMCPSkillReadResultEvent::with(
     *   id: ...,
     *   content: ...,
     *   isError: ...,
     *   mcpSkillReadID: ...,
     *   processedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsAgentMCPSkillReadResultEvent())
     *   ->withID(...)
     *   ->withContent(...)
     *   ->withIsError(...)
     *   ->withMCPSkillReadID(...)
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
        string $mcpSkillReadID,
        \DateTimeInterface $processedAt,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['content'] = $content;
        $self['isError'] = $isError;
        $self['mcpSkillReadID'] = $mcpSkillReadID;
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
     * What the model received from the read, or why the read failed or was denied.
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
     * True if the read failed or was denied.
     */
    public function withIsError(bool $isError): self
    {
        $self = clone $this;
        $self['isError'] = $isError;

        return $self;
    }

    /**
     * The id of the `agent.mcp_skill_read` event this result corresponds to.
     */
    public function withMCPSkillReadID(string $mcpSkillReadID): self
    {
        $self = clone $this;
        $self['mcpSkillReadID'] = $mcpSkillReadID;

        return $self;
    }

    /**
     * Timestamp when this event was processed.
     */
    public function withProcessedAt(\DateTimeInterface $processedAt): self
    {
        $self = clone $this;
        $self['processedAt'] = $processedAt;

        return $self;
    }

    /**
     * @param 'agent.mcp_skill_read_result' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
