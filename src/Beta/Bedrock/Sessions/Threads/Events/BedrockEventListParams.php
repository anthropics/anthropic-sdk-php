<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Threads\Events;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Lists the thread's events. The result of a built-in tool call can be a `user.tool_result` event or an `agent.tool_result` event, so handle both.
 *
 * @see Anthropic\Services\Beta\Bedrock\Sessions\Threads\BedrockEventsService::list()
 *
 * @phpstan-type BedrockEventListParamsShape = array{
 *   sessionID: string,
 *   limit?: int|null,
 *   page?: string|null,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class BedrockEventListParams implements BaseModel
{
    /** @use SdkModel<BedrockEventListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Unique identifier of the session the thread belongs to.
     */
    #[Required]
    public string $sessionID;

    /**
     * Maximum results per page. Default 1000, maximum 1000.
     */
    #[Optional]
    public ?int $limit;

    /**
     * Opaque pagination cursor from a previous response's `next_page`. Forward-only.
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

    /**
     * `new BedrockEventListParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BedrockEventListParams::with(sessionID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BedrockEventListParams())->withSessionID(...)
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
        string $sessionID,
        ?int $limit = null,
        ?string $page = null,
        ?array $betas = null,
    ): self {
        $self = new self;

        $self['sessionID'] = $sessionID;

        null !== $limit && $self['limit'] = $limit;
        null !== $page && $self['page'] = $page;
        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * Unique identifier of the session the thread belongs to.
     */
    public function withSessionID(string $sessionID): self
    {
        $self = clone $this;
        $self['sessionID'] = $sessionID;

        return $self;
    }

    /**
     * Maximum results per page. Default 1000, maximum 1000.
     */
    public function withLimit(int $limit): self
    {
        $self = clone $this;
        $self['limit'] = $limit;

        return $self;
    }

    /**
     * Opaque pagination cursor from a previous response's `next_page`. Forward-only.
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
