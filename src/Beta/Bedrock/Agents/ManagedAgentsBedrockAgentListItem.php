<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A Managed Agents `agent` on Amazon Bedrock, as a list returns it, with only these fields. To read the other fields, such as `system`, `tools` and `metadata`, retrieve the agent by its `id`, with `version` for a version that is not the current one.
 *
 * @phpstan-import-type ManagedAgentsBedrockAgentListItemModelShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentListItemModel
 *
 * @phpstan-type ManagedAgentsBedrockAgentListItemShape = array{
 *   id: string,
 *   archivedAt: \DateTimeInterface|null,
 *   createdAt: \DateTimeInterface,
 *   model: ManagedAgentsBedrockAgentListItemModel|ManagedAgentsBedrockAgentListItemModelShape,
 *   name: string,
 *   resourceARN: string|null,
 *   type: 'agent',
 *   updatedAt: \DateTimeInterface,
 *   version: int,
 * }
 */
final class ManagedAgentsBedrockAgentListItem implements BaseModel
{
    /** @use SdkModel<ManagedAgentsBedrockAgentListItemShape> */
    use SdkModel;

    /** @var 'agent' $type */
    #[Required(type: new ConstantOf('agent'))]
    public string $type = 'agent';

    /**
     * Unique identifier of the agent.
     */
    #[Required]
    public string $id;

    /**
     * When the agent was archived. Null if not archived.
     */
    #[Required('archived_at')]
    public ?\DateTimeInterface $archivedAt;

    /**
     * When version 1 was created. The same on every version.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * Model the agent uses. A list returns only the model's `id`.
     */
    #[Required]
    public ManagedAgentsBedrockAgentListItemModel $model;

    /**
     * Human-readable name of the agent.
     */
    #[Required]
    public string $name;

    /**
     * ARN of the agent itself, not of an IAM role. It never changes. Null for an agent that was created without one.
     */
    #[Required('resource_arn')]
    public ?string $resourceARN;

    /**
     * When this version was written.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * The version of the agent that this item shows. In the list of agents, it is the agent's current version. In the list of an agent's versions, each item shows a different version. Starts at 1 and increments when an update changes the agent.
     */
    #[Required]
    public int $version;

    /**
     * `new ManagedAgentsBedrockAgentListItem()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsBedrockAgentListItem::with(
     *   id: ...,
     *   archivedAt: ...,
     *   createdAt: ...,
     *   model: ...,
     *   name: ...,
     *   resourceARN: ...,
     *   updatedAt: ...,
     *   version: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsBedrockAgentListItem())
     *   ->withID(...)
     *   ->withArchivedAt(...)
     *   ->withCreatedAt(...)
     *   ->withModel(...)
     *   ->withName(...)
     *   ->withResourceARN(...)
     *   ->withUpdatedAt(...)
     *   ->withVersion(...)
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
     * @param ManagedAgentsBedrockAgentListItemModel|ManagedAgentsBedrockAgentListItemModelShape $model
     */
    public static function with(
        string $id,
        ?\DateTimeInterface $archivedAt,
        \DateTimeInterface $createdAt,
        ManagedAgentsBedrockAgentListItemModel|array $model,
        string $name,
        ?string $resourceARN,
        \DateTimeInterface $updatedAt,
        int $version,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['archivedAt'] = $archivedAt;
        $self['createdAt'] = $createdAt;
        $self['model'] = $model;
        $self['name'] = $name;
        $self['resourceARN'] = $resourceARN;
        $self['updatedAt'] = $updatedAt;
        $self['version'] = $version;

        return $self;
    }

    /**
     * Unique identifier of the agent.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * When the agent was archived. Null if not archived.
     */
    public function withArchivedAt(?\DateTimeInterface $archivedAt): self
    {
        $self = clone $this;
        $self['archivedAt'] = $archivedAt;

        return $self;
    }

    /**
     * When version 1 was created. The same on every version.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * Model the agent uses. A list returns only the model's `id`.
     *
     * @param ManagedAgentsBedrockAgentListItemModel|ManagedAgentsBedrockAgentListItemModelShape $model
     */
    public function withModel(
        ManagedAgentsBedrockAgentListItemModel|array $model
    ): self {
        $self = clone $this;
        $self['model'] = $model;

        return $self;
    }

    /**
     * Human-readable name of the agent.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * ARN of the agent itself, not of an IAM role. It never changes. Null for an agent that was created without one.
     */
    public function withResourceARN(?string $resourceARN): self
    {
        $self = clone $this;
        $self['resourceARN'] = $resourceARN;

        return $self;
    }

    /**
     * @param 'agent' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * When this version was written.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * The version of the agent that this item shows. In the list of agents, it is the agent's current version. In the list of an agent's versions, each item shows a different version. Starts at 1 and increments when an update changes the agent.
     */
    public function withVersion(int $version): self
    {
        $self = clone $this;
        $self['version'] = $version;

        return $self;
    }
}
