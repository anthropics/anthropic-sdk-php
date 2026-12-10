<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Repositories;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Replace the GitHub repositories a Bundle grants Claude read and write access to. `repositories` left out changes nothing, and null or an empty list clears them. An entry the Bundle does not hold must be available to the organization. Access that a read does not return is left as it is, except that adding `owner/*` removes access to a repository that Claude's GitHub App no longer reaches in that GitHub organization. The later of two updates wins. Some Bundles are managed in claude.ai, and an update of one returns 400.
 *
 * @see Anthropic\Services\Beta\Organization\ClaudeTag\Bundles\RepositoriesService::update()
 *
 * @phpstan-type RepositoryUpdateParamsShape = array{
 *   repositories?: list<string>|null,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class RepositoryUpdateParams implements BaseModel
{
    /** @use SdkModel<RepositoryUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The whole list, in the forms a read returns. Order and letter case are ignored. At most 1,000 distinct entries when the update adds one. Null or an empty list clears it.
     *
     * @var list<string>|null $repositories
     */
    #[Optional(list: 'string', nullable: true)]
    public ?array $repositories;

    /**
     * This endpoint is in beta: requests must send `experimental-claude-tag-2026-10-21` in this header.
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
     * @param list<string>|null $repositories
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(
        ?array $repositories = null,
        ?array $betas = null,
    ): self {
        $self = new self;

        null !== $repositories && $self['repositories'] = $repositories;
        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * The whole list, in the forms a read returns. Order and letter case are ignored. At most 1,000 distinct entries when the update adds one. Null or an empty list clears it.
     *
     * @param list<string>|null $repositories
     */
    public function withRepositories(?array $repositories): self
    {
        $self = clone $this;
        $self['repositories'] = $repositories;

        return $self;
    }

    /**
     * This endpoint is in beta: requests must send `experimental-claude-tag-2026-10-21` in this header.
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
