<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\MemoryStores;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * List Memory Stores
 *
 * @see Anthropic\Services\Beta\Bedrock\BedrockMemoryStoresService::list()
 *
 * @phpstan-type BedrockMemoryStoreListParamsShape = array{
 *   createdAtGte?: \DateTimeInterface|null,
 *   createdAtLte?: \DateTimeInterface|null,
 *   createdByMe?: bool|null,
 *   includeArchived?: bool|null,
 *   limit?: int|null,
 *   page?: string|null,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class BedrockMemoryStoreListParams implements BaseModel
{
    /** @use SdkModel<BedrockMemoryStoreListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Return only memory stores created at or after this time (inclusive).
     */
    #[Optional]
    public ?\DateTimeInterface $createdAtGte;

    /**
     * Return only memory stores created at or before this time.
     */
    #[Optional]
    public ?\DateTimeInterface $createdAtLte;

    /**
     * When true, returns only memory stores that the caller created. Default: false.
     */
    #[Optional]
    public ?bool $createdByMe;

    /**
     * Include archived stores in results. Defaults to false.
     */
    #[Optional]
    public ?bool $includeArchived;

    /**
     * Maximum number of stores to return per page. Default 20, maximum 100.
     */
    #[Optional]
    public ?int $limit;

    /**
     * Opaque pagination cursor from a previous response. It doesn't carry filters: resend them with every request.
     */
    #[Optional]
    public ?string $page;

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
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(
        ?\DateTimeInterface $createdAtGte = null,
        ?\DateTimeInterface $createdAtLte = null,
        ?bool $createdByMe = null,
        ?bool $includeArchived = null,
        ?int $limit = null,
        ?string $page = null,
        ?array $betas = null,
    ): self {
        $self = new self;

        null !== $createdAtGte && $self['createdAtGte'] = $createdAtGte;
        null !== $createdAtLte && $self['createdAtLte'] = $createdAtLte;
        null !== $createdByMe && $self['createdByMe'] = $createdByMe;
        null !== $includeArchived && $self['includeArchived'] = $includeArchived;
        null !== $limit && $self['limit'] = $limit;
        null !== $page && $self['page'] = $page;
        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * Return only memory stores created at or after this time (inclusive).
     */
    public function withCreatedAtGte(\DateTimeInterface $createdAtGte): self
    {
        $self = clone $this;
        $self['createdAtGte'] = $createdAtGte;

        return $self;
    }

    /**
     * Return only memory stores created at or before this time.
     */
    public function withCreatedAtLte(\DateTimeInterface $createdAtLte): self
    {
        $self = clone $this;
        $self['createdAtLte'] = $createdAtLte;

        return $self;
    }

    /**
     * When true, returns only memory stores that the caller created. Default: false.
     */
    public function withCreatedByMe(bool $createdByMe): self
    {
        $self = clone $this;
        $self['createdByMe'] = $createdByMe;

        return $self;
    }

    /**
     * Include archived stores in results. Defaults to false.
     */
    public function withIncludeArchived(bool $includeArchived): self
    {
        $self = clone $this;
        $self['includeArchived'] = $includeArchived;

        return $self;
    }

    /**
     * Maximum number of stores to return per page. Default 20, maximum 100.
     */
    public function withLimit(int $limit): self
    {
        $self = clone $this;
        $self['limit'] = $limit;

        return $self;
    }

    /**
     * Opaque pagination cursor from a previous response. It doesn't carry filters: resend them with every request.
     */
    public function withPage(string $page): self
    {
        $self = clone $this;
        $self['page'] = $page;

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
