<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\MemoryStores\MemoryVersions;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\MemoryStores\Memories\ManagedAgentsMemoryView;
use Anthropic\Beta\MemoryStores\MemoryVersions\ManagedAgentsMemoryVersionOperation;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * List Memory Versions
 *
 * @see Anthropic\Services\Beta\Bedrock\MemoryStores\BedrockMemoryVersionsService::list()
 *
 * @phpstan-type BedrockMemoryVersionListParamsShape = array{
 *   createdAtGte?: \DateTimeInterface|null,
 *   createdAtLte?: \DateTimeInterface|null,
 *   createdByMe?: bool|null,
 *   limit?: int|null,
 *   memoryID?: string|null,
 *   operation?: null|ManagedAgentsMemoryVersionOperation|value-of<ManagedAgentsMemoryVersionOperation>,
 *   page?: string|null,
 *   sessionID?: string|null,
 *   sessionThreadID?: string|null,
 *   toolUseID?: string|null,
 *   view?: null|ManagedAgentsMemoryView|value-of<ManagedAgentsMemoryView>,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class BedrockMemoryVersionListParams implements BaseModel
{
    /** @use SdkModel<BedrockMemoryVersionListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Return versions created at or after this time (inclusive).
     */
    #[Optional]
    public ?\DateTimeInterface $createdAtGte;

    /**
     * Return versions created at or before this time (inclusive).
     */
    #[Optional]
    public ?\DateTimeInterface $createdAtLte;

    /**
     * When true, returns only versions that the caller wrote through the API. Default: false.
     */
    #[Optional]
    public ?bool $createdByMe;

    /**
     * The maximum number of versions to return per page, from 1 to 100. Defaults to 20. With `view=full`, a page holds at most 20 versions.
     */
    #[Optional]
    public ?int $limit;

    /**
     * Return only versions of the memory with this ID (`mem_...`). The filter follows renames and still works after the memory is deleted.
     */
    #[Optional]
    public ?string $memoryID;

    /**
     * Return only versions that record this kind of change.
     *
     * @var value-of<ManagedAgentsMemoryVersionOperation>|null $operation
     */
    #[Optional(enum: ManagedAgentsMemoryVersionOperation::class)]
    public ?string $operation;

    /**
     * Opaque pagination cursor from a previous response.
     */
    #[Optional]
    public ?string $page;

    /**
     * Return only versions that an agent of the session with this ID wrote.
     */
    #[Optional]
    public ?string $sessionID;

    /**
     * Return only versions that the agent of the thread with this ID wrote.
     */
    #[Optional]
    public ?string $sessionThreadID;

    /**
     * Return only the version that the tool call with this `agent.tool_use` event ID appended, if it appended one.
     */
    #[Optional]
    public ?string $toolUseID;

    /**
     * Whether a `memory` or `memory_version` in the response includes its `content`. Defaults to `full` on retrieve operations and to `basic` on list, create, and update operations.
     *
     * With `full`, list operations return at most 20 items per page.
     *
     * @var value-of<ManagedAgentsMemoryView>|null $view
     */
    #[Optional(enum: ManagedAgentsMemoryView::class)]
    public ?string $view;

    /**
     * This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     *
     * @var list<string|value-of<AnthropicBeta>>|null $betas
     */
    #[Optional(list: AnthropicBeta::class)]
    public ?array $betas;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param ManagedAgentsMemoryVersionOperation|value-of<ManagedAgentsMemoryVersionOperation>|null $operation
     * @param ManagedAgentsMemoryView|value-of<ManagedAgentsMemoryView>|null $view
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(
        ?\DateTimeInterface $createdAtGte = null,
        ?\DateTimeInterface $createdAtLte = null,
        ?bool $createdByMe = null,
        ?int $limit = null,
        ?string $memoryID = null,
        ManagedAgentsMemoryVersionOperation|string|null $operation = null,
        ?string $page = null,
        ?string $sessionID = null,
        ?string $sessionThreadID = null,
        ?string $toolUseID = null,
        ManagedAgentsMemoryView|string|null $view = null,
        ?array $betas = null,
    ): self {
        $self = new self;

        null !== $createdAtGte && $self['createdAtGte'] = $createdAtGte;
        null !== $createdAtLte && $self['createdAtLte'] = $createdAtLte;
        null !== $createdByMe && $self['createdByMe'] = $createdByMe;
        null !== $limit && $self['limit'] = $limit;
        null !== $memoryID && $self['memoryID'] = $memoryID;
        null !== $operation && $self['operation'] = $operation;
        null !== $page && $self['page'] = $page;
        null !== $sessionID && $self['sessionID'] = $sessionID;
        null !== $sessionThreadID && $self['sessionThreadID'] = $sessionThreadID;
        null !== $toolUseID && $self['toolUseID'] = $toolUseID;
        null !== $view && $self['view'] = $view;
        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * Return versions created at or after this time (inclusive).
     */
    public function withCreatedAtGte(\DateTimeInterface $createdAtGte): self
    {
        $self = clone $this;
        $self['createdAtGte'] = $createdAtGte;

        return $self;
    }

    /**
     * Return versions created at or before this time (inclusive).
     */
    public function withCreatedAtLte(\DateTimeInterface $createdAtLte): self
    {
        $self = clone $this;
        $self['createdAtLte'] = $createdAtLte;

        return $self;
    }

    /**
     * When true, returns only versions that the caller wrote through the API. Default: false.
     */
    public function withCreatedByMe(bool $createdByMe): self
    {
        $self = clone $this;
        $self['createdByMe'] = $createdByMe;

        return $self;
    }

    /**
     * The maximum number of versions to return per page, from 1 to 100. Defaults to 20. With `view=full`, a page holds at most 20 versions.
     */
    public function withLimit(int $limit): self
    {
        $self = clone $this;
        $self['limit'] = $limit;

        return $self;
    }

    /**
     * Return only versions of the memory with this ID (`mem_...`). The filter follows renames and still works after the memory is deleted.
     */
    public function withMemoryID(string $memoryID): self
    {
        $self = clone $this;
        $self['memoryID'] = $memoryID;

        return $self;
    }

    /**
     * Return only versions that record this kind of change.
     *
     * @param ManagedAgentsMemoryVersionOperation|value-of<ManagedAgentsMemoryVersionOperation> $operation
     */
    public function withOperation(
        ManagedAgentsMemoryVersionOperation|string $operation
    ): self {
        $self = clone $this;
        $self['operation'] = $operation;

        return $self;
    }

    /**
     * Opaque pagination cursor from a previous response.
     */
    public function withPage(string $page): self
    {
        $self = clone $this;
        $self['page'] = $page;

        return $self;
    }

    /**
     * Return only versions that an agent of the session with this ID wrote.
     */
    public function withSessionID(string $sessionID): self
    {
        $self = clone $this;
        $self['sessionID'] = $sessionID;

        return $self;
    }

    /**
     * Return only versions that the agent of the thread with this ID wrote.
     */
    public function withSessionThreadID(string $sessionThreadID): self
    {
        $self = clone $this;
        $self['sessionThreadID'] = $sessionThreadID;

        return $self;
    }

    /**
     * Return only the version that the tool call with this `agent.tool_use` event ID appended, if it appended one.
     */
    public function withToolUseID(string $toolUseID): self
    {
        $self = clone $this;
        $self['toolUseID'] = $toolUseID;

        return $self;
    }

    /**
     * Whether a `memory` or `memory_version` in the response includes its `content`. Defaults to `full` on retrieve operations and to `basic` on list, create, and update operations.
     *
     * With `full`, list operations return at most 20 items per page.
     *
     * @param ManagedAgentsMemoryView|value-of<ManagedAgentsMemoryView> $view
     */
    public function withView(ManagedAgentsMemoryView|string $view): self
    {
        $self = clone $this;
        $self['view'] = $view;

        return $self;
    }

    /**
     * This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     *
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas
     */
    public function withBetas(array $betas): self
    {
        $self = clone $this;
        $self['betas'] = $betas;

        return $self;
    }
}
