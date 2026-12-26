<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\MemoryStores\MemoryVersions;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Redact a Memory Version
 *
 * @see Anthropic\Services\Beta\Bedrock\MemoryStores\BedrockMemoryVersionsService::redact()
 *
 * @phpstan-type BedrockMemoryVersionRedactParamsShape = array{
 *   memoryStoreID: string,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class BedrockMemoryVersionRedactParams implements BaseModel
{
    /** @use SdkModel<BedrockMemoryVersionRedactParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The ID of the memory store that holds the version (`memstore_...`).
     */
    #[Required]
    public string $memoryStoreID;

    /**
     * This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     *
     * @var list<string|value-of<AnthropicBeta>>|null $betas
     */
    #[Optional(list: AnthropicBeta::class)]
    public ?array $betas;

    /**
     * `new BedrockMemoryVersionRedactParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BedrockMemoryVersionRedactParams::with(memoryStoreID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BedrockMemoryVersionRedactParams())->withMemoryStoreID(...)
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
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(
        string $memoryStoreID,
        ?array $betas = null,
    ): self {
        $self = new self;

        $self['memoryStoreID'] = $memoryStoreID;

        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * The ID of the memory store that holds the version (`memstore_...`).
     */
    public function withMemoryStoreID(string $memoryStoreID): self
    {
        $self = clone $this;
        $self['memoryStoreID'] = $memoryStoreID;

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
