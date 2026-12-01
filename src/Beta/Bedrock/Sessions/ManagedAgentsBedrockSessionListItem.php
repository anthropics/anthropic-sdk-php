<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions;

use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionListItem\Status;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A Managed Agents `session` on Amazon Bedrock, as the list of sessions returns it. This type has only these fields. Of a session's resources, a list shows only the memory stores, each as its type tag and two IDs. To read the other fields, such as `metadata`, `stats`, the full `agent` and every resource in full, retrieve the session by its `id`.
 *
 * @phpstan-import-type ManagedAgentsBedrockSessionListItemAgentShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionListItemAgent
 * @phpstan-import-type ManagedAgentsBedrockSessionListItemMemoryStoreResourceShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionListItemMemoryStoreResource
 * @phpstan-import-type ManagedAgentsBedrockSessionListItemUsageShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSessionListItemUsage
 *
 * @phpstan-type ManagedAgentsBedrockSessionListItemShape = array{
 *   id: string,
 *   agent: ManagedAgentsBedrockSessionListItemAgent|ManagedAgentsBedrockSessionListItemAgentShape,
 *   archivedAt: \DateTimeInterface|null,
 *   createdAt: \DateTimeInterface,
 *   createdByMe: bool,
 *   resourceARN: string|null,
 *   resources: list<ManagedAgentsBedrockSessionListItemMemoryStoreResource|ManagedAgentsBedrockSessionListItemMemoryStoreResourceShape>,
 *   status: Status|value-of<Status>,
 *   title: string|null,
 *   type: 'session',
 *   updatedAt: \DateTimeInterface,
 *   usage: null|ManagedAgentsBedrockSessionListItemUsage|ManagedAgentsBedrockSessionListItemUsageShape,
 * }
 */
final class ManagedAgentsBedrockSessionListItem implements BaseModel
{
    /** @use SdkModel<ManagedAgentsBedrockSessionListItemShape> */
    use SdkModel;

    /** @var 'session' $type */
    #[Required(type: new ConstantOf('session'))]
    public string $type = 'session';

    /**
     * Unique identifier of the session.
     */
    #[Required]
    public string $id;

    /**
     * The ID and the version of the agent that the session was created from. Retrieve the session to read its copy of the agent.
     */
    #[Required]
    public ManagedAgentsBedrockSessionListItemAgent $agent;

    /**
     * When the session was archived. Null if not archived.
     */
    #[Required('archived_at')]
    public ?\DateTimeInterface $archivedAt;

    /**
     * When the session was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * True when the caller that made this list request created the session. Otherwise false.
     */
    #[Required('created_by_me')]
    public bool $createdByMe;

    /**
     * ARN of the session itself, not of an IAM role. It never changes. Null for a session that was created without one.
     */
    #[Required('resource_arn')]
    public ?string $resourceARN;

    /**
     * The session's memory store resources, each as its type tag and two IDs. A list shows no other kind of resource: a session whose resources are all of other kinds has an empty list here. Retrieve the session to read every resource in full.
     *
     * @var list<ManagedAgentsBedrockSessionListItemMemoryStoreResource> $resources
     */
    #[Required(
        list: ManagedAgentsBedrockSessionListItemMemoryStoreResource::class
    )]
    public array $resources;

    /**
     * Current status of the session.
     *
     * @var value-of<Status> $status
     */
    #[Required(enum: Status::class)]
    public string $status;

    /**
     * Human-readable session title. Null until set.
     */
    #[Required]
    public ?string $title;

    /**
     * When the session was last updated.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * Cumulative token usage for the session. A list returns only `input_tokens` and `output_tokens`.
     */
    #[Required]
    public ?ManagedAgentsBedrockSessionListItemUsage $usage;

    /**
     * `new ManagedAgentsBedrockSessionListItem()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsBedrockSessionListItem::with(
     *   id: ...,
     *   agent: ...,
     *   archivedAt: ...,
     *   createdAt: ...,
     *   createdByMe: ...,
     *   resourceARN: ...,
     *   resources: ...,
     *   status: ...,
     *   title: ...,
     *   updatedAt: ...,
     *   usage: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsBedrockSessionListItem())
     *   ->withID(...)
     *   ->withAgent(...)
     *   ->withArchivedAt(...)
     *   ->withCreatedAt(...)
     *   ->withCreatedByMe(...)
     *   ->withResourceARN(...)
     *   ->withResources(...)
     *   ->withStatus(...)
     *   ->withTitle(...)
     *   ->withUpdatedAt(...)
     *   ->withUsage(...)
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
     * @param ManagedAgentsBedrockSessionListItemAgent|ManagedAgentsBedrockSessionListItemAgentShape $agent
     * @param list<ManagedAgentsBedrockSessionListItemMemoryStoreResource|ManagedAgentsBedrockSessionListItemMemoryStoreResourceShape> $resources
     * @param Status|value-of<Status> $status
     * @param ManagedAgentsBedrockSessionListItemUsage|ManagedAgentsBedrockSessionListItemUsageShape|null $usage
     */
    public static function with(
        string $id,
        ManagedAgentsBedrockSessionListItemAgent|array $agent,
        ?\DateTimeInterface $archivedAt,
        \DateTimeInterface $createdAt,
        bool $createdByMe,
        ?string $resourceARN,
        array $resources,
        Status|string $status,
        ?string $title,
        \DateTimeInterface $updatedAt,
        ManagedAgentsBedrockSessionListItemUsage|array|null $usage,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['agent'] = $agent;
        $self['archivedAt'] = $archivedAt;
        $self['createdAt'] = $createdAt;
        $self['createdByMe'] = $createdByMe;
        $self['resourceARN'] = $resourceARN;
        $self['resources'] = $resources;
        $self['status'] = $status;
        $self['title'] = $title;
        $self['updatedAt'] = $updatedAt;
        $self['usage'] = $usage;

        return $self;
    }

    /**
     * Unique identifier of the session.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * The ID and the version of the agent that the session was created from. Retrieve the session to read its copy of the agent.
     *
     * @param ManagedAgentsBedrockSessionListItemAgent|ManagedAgentsBedrockSessionListItemAgentShape $agent
     */
    public function withAgent(
        ManagedAgentsBedrockSessionListItemAgent|array $agent
    ): self {
        $self = clone $this;
        $self['agent'] = $agent;

        return $self;
    }

    /**
     * When the session was archived. Null if not archived.
     */
    public function withArchivedAt(?\DateTimeInterface $archivedAt): self
    {
        $self = clone $this;
        $self['archivedAt'] = $archivedAt;

        return $self;
    }

    /**
     * When the session was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * True when the caller that made this list request created the session. Otherwise false.
     */
    public function withCreatedByMe(bool $createdByMe): self
    {
        $self = clone $this;
        $self['createdByMe'] = $createdByMe;

        return $self;
    }

    /**
     * ARN of the session itself, not of an IAM role. It never changes. Null for a session that was created without one.
     */
    public function withResourceARN(?string $resourceARN): self
    {
        $self = clone $this;
        $self['resourceARN'] = $resourceARN;

        return $self;
    }

    /**
     * The session's memory store resources, each as its type tag and two IDs. A list shows no other kind of resource: a session whose resources are all of other kinds has an empty list here. Retrieve the session to read every resource in full.
     *
     * @param list<ManagedAgentsBedrockSessionListItemMemoryStoreResource|ManagedAgentsBedrockSessionListItemMemoryStoreResourceShape> $resources
     */
    public function withResources(array $resources): self
    {
        $self = clone $this;
        $self['resources'] = $resources;

        return $self;
    }

    /**
     * Current status of the session.
     *
     * @param Status|value-of<Status> $status
     */
    public function withStatus(Status|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * Human-readable session title. Null until set.
     */
    public function withTitle(?string $title): self
    {
        $self = clone $this;
        $self['title'] = $title;

        return $self;
    }

    /**
     * @param 'session' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * When the session was last updated.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * Cumulative token usage for the session. A list returns only `input_tokens` and `output_tokens`.
     *
     * @param ManagedAgentsBedrockSessionListItemUsage|ManagedAgentsBedrockSessionListItemUsageShape|null $usage
     */
    public function withUsage(
        ManagedAgentsBedrockSessionListItemUsage|array|null $usage
    ): self {
        $self = clone $this;
        $self['usage'] = $usage;

        return $self;
    }
}
