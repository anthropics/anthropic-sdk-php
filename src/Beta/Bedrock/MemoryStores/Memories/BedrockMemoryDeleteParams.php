<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\MemoryStores\Memories;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Delete a Memory
 *
 * @see Anthropic\Services\Beta\Bedrock\MemoryStores\BedrockMemoriesService::delete()
 *
 * @phpstan-type BedrockMemoryDeleteParamsShape = array{
 *   memoryStoreID: string,
 *   expectedContentSha256?: string|null,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class BedrockMemoryDeleteParams implements BaseModel
{
    /** @use SdkModel<BedrockMemoryDeleteParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The ID of the memory store that holds the memory (`memstore_...`).
     */
    #[Required]
    public string $memoryStoreID;

    /**
     * Delete the memory only if its current `content_sha256` equals this value, given as 64 lowercase hexadecimal characters. Omit it to delete unconditionally. If the hashes differ, the request fails with HTTP status 409 and nothing is deleted.
     */
    #[Optional]
    public ?string $expectedContentSha256;

    /**
     * This endpoint is in beta: requests must send `managed-agents-2026-04-01` in this header.
     *
     * @var list<string|value-of<AnthropicBeta>>|null $betas
     */
    #[Optional(list: AnthropicBeta::class)]
    public ?array $betas;

    /**
     * `new BedrockMemoryDeleteParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BedrockMemoryDeleteParams::with(memoryStoreID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BedrockMemoryDeleteParams())->withMemoryStoreID(...)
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
        ?string $expectedContentSha256 = null,
        ?array $betas = null,
    ): self {
        $self = new self;

        $self['memoryStoreID'] = $memoryStoreID;

        null !== $expectedContentSha256 && $self['expectedContentSha256'] = $expectedContentSha256;
        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * The ID of the memory store that holds the memory (`memstore_...`).
     */
    public function withMemoryStoreID(string $memoryStoreID): self
    {
        $self = clone $this;
        $self['memoryStoreID'] = $memoryStoreID;

        return $self;
    }

    /**
     * Delete the memory only if its current `content_sha256` equals this value, given as 64 lowercase hexadecimal characters. Omit it to delete unconditionally. If the hashes differ, the request fails with HTTP status 409 and nothing is deleted.
     */
    public function withExpectedContentSha256(
        string $expectedContentSha256
    ): self {
        $self = clone $this;
        $self['expectedContentSha256'] = $expectedContentSha256;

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
