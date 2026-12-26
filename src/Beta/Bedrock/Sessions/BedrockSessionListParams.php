<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Bedrock\Sessions\BedrockSessionListParams\Order;
use Anthropic\Beta\Bedrock\Sessions\BedrockSessionListParams\Status;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * List Sessions
 *
 * @see Anthropic\Services\Beta\Bedrock\BedrockSessionsService::list()
 *
 * @phpstan-type BedrockSessionListParamsShape = array{
 *   agentID?: string|null,
 *   agentVersion?: int|null,
 *   createdAtGt?: \DateTimeInterface|null,
 *   createdAtGte?: \DateTimeInterface|null,
 *   createdAtLt?: \DateTimeInterface|null,
 *   createdAtLte?: \DateTimeInterface|null,
 *   createdByMe?: bool|null,
 *   includeArchived?: bool|null,
 *   limit?: int|null,
 *   memoryStoreID?: string|null,
 *   order?: null|Order|value-of<Order>,
 *   page?: string|null,
 *   statuses?: list<Status|value-of<Status>>|null,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class BedrockSessionListParams implements BaseModel
{
    /** @use SdkModel<BedrockSessionListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Filter sessions created with this agent ID.
     */
    #[Optional]
    public ?string $agentID;

    /**
     * Filter by agent version. Only applies when `agent_id` is also set.
     */
    #[Optional]
    public ?int $agentVersion;

    /**
     * Return sessions created after this time (exclusive).
     */
    #[Optional]
    public ?\DateTimeInterface $createdAtGt;

    /**
     * Return sessions created at or after this time (inclusive).
     */
    #[Optional]
    public ?\DateTimeInterface $createdAtGte;

    /**
     * Return sessions created before this time (exclusive).
     */
    #[Optional]
    public ?\DateTimeInterface $createdAtLt;

    /**
     * Return sessions created at or before this time (inclusive).
     */
    #[Optional]
    public ?\DateTimeInterface $createdAtLte;

    /**
     * When true, returns only sessions that the caller created. Default: false.
     */
    #[Optional]
    public ?bool $createdByMe;

    /**
     * When true, includes archived sessions. Default: false (exclude archived).
     */
    #[Optional]
    public ?bool $includeArchived;

    /**
     * Maximum results per page. Default 100, maximum 100.
     */
    #[Optional]
    public ?int $limit;

    /**
     * Filter sessions whose resources contain a `memory_store` with this memory store ID.
     */
    #[Optional]
    public ?string $memoryStoreID;

    /**
     * Sort direction for results, ordered by `created_at`. Defaults to `desc` (newest first).
     *
     * @var value-of<Order>|null $order
     */
    #[Optional(enum: Order::class)]
    public ?string $order;

    /**
     * Opaque pagination cursor from a previous response.
     */
    #[Optional]
    public ?string $page;

    /**
     * Filter by session status. Repeat the parameter to match any of multiple statuses.
     *
     * @var list<value-of<Status>>|null $statuses
     */
    #[Optional(list: Status::class)]
    public ?array $statuses;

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
     * @param Order|value-of<Order>|null $order
     * @param list<Status|value-of<Status>>|null $statuses
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(
        ?string $agentID = null,
        ?int $agentVersion = null,
        ?\DateTimeInterface $createdAtGt = null,
        ?\DateTimeInterface $createdAtGte = null,
        ?\DateTimeInterface $createdAtLt = null,
        ?\DateTimeInterface $createdAtLte = null,
        ?bool $createdByMe = null,
        ?bool $includeArchived = null,
        ?int $limit = null,
        ?string $memoryStoreID = null,
        Order|string|null $order = null,
        ?string $page = null,
        ?array $statuses = null,
        ?array $betas = null,
    ): self {
        $self = new self;

        null !== $agentID && $self['agentID'] = $agentID;
        null !== $agentVersion && $self['agentVersion'] = $agentVersion;
        null !== $createdAtGt && $self['createdAtGt'] = $createdAtGt;
        null !== $createdAtGte && $self['createdAtGte'] = $createdAtGte;
        null !== $createdAtLt && $self['createdAtLt'] = $createdAtLt;
        null !== $createdAtLte && $self['createdAtLte'] = $createdAtLte;
        null !== $createdByMe && $self['createdByMe'] = $createdByMe;
        null !== $includeArchived && $self['includeArchived'] = $includeArchived;
        null !== $limit && $self['limit'] = $limit;
        null !== $memoryStoreID && $self['memoryStoreID'] = $memoryStoreID;
        null !== $order && $self['order'] = $order;
        null !== $page && $self['page'] = $page;
        null !== $statuses && $self['statuses'] = $statuses;
        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * Filter sessions created with this agent ID.
     */
    public function withAgentID(string $agentID): self
    {
        $self = clone $this;
        $self['agentID'] = $agentID;

        return $self;
    }

    /**
     * Filter by agent version. Only applies when `agent_id` is also set.
     */
    public function withAgentVersion(int $agentVersion): self
    {
        $self = clone $this;
        $self['agentVersion'] = $agentVersion;

        return $self;
    }

    /**
     * Return sessions created after this time (exclusive).
     */
    public function withCreatedAtGt(\DateTimeInterface $createdAtGt): self
    {
        $self = clone $this;
        $self['createdAtGt'] = $createdAtGt;

        return $self;
    }

    /**
     * Return sessions created at or after this time (inclusive).
     */
    public function withCreatedAtGte(\DateTimeInterface $createdAtGte): self
    {
        $self = clone $this;
        $self['createdAtGte'] = $createdAtGte;

        return $self;
    }

    /**
     * Return sessions created before this time (exclusive).
     */
    public function withCreatedAtLt(\DateTimeInterface $createdAtLt): self
    {
        $self = clone $this;
        $self['createdAtLt'] = $createdAtLt;

        return $self;
    }

    /**
     * Return sessions created at or before this time (inclusive).
     */
    public function withCreatedAtLte(\DateTimeInterface $createdAtLte): self
    {
        $self = clone $this;
        $self['createdAtLte'] = $createdAtLte;

        return $self;
    }

    /**
     * When true, returns only sessions that the caller created. Default: false.
     */
    public function withCreatedByMe(bool $createdByMe): self
    {
        $self = clone $this;
        $self['createdByMe'] = $createdByMe;

        return $self;
    }

    /**
     * When true, includes archived sessions. Default: false (exclude archived).
     */
    public function withIncludeArchived(bool $includeArchived): self
    {
        $self = clone $this;
        $self['includeArchived'] = $includeArchived;

        return $self;
    }

    /**
     * Maximum results per page. Default 100, maximum 100.
     */
    public function withLimit(int $limit): self
    {
        $self = clone $this;
        $self['limit'] = $limit;

        return $self;
    }

    /**
     * Filter sessions whose resources contain a `memory_store` with this memory store ID.
     */
    public function withMemoryStoreID(string $memoryStoreID): self
    {
        $self = clone $this;
        $self['memoryStoreID'] = $memoryStoreID;

        return $self;
    }

    /**
     * Sort direction for results, ordered by `created_at`. Defaults to `desc` (newest first).
     *
     * @param Order|value-of<Order> $order
     */
    public function withOrder(Order|string $order): self
    {
        $self = clone $this;
        $self['order'] = $order;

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
     * Filter by session status. Repeat the parameter to match any of multiple statuses.
     *
     * @param list<Status|value-of<Status>> $statuses
     */
    public function withStatuses(array $statuses): self
    {
        $self = clone $this;
        $self['statuses'] = $statuses;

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
