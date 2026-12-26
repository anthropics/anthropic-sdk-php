<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Change a Bundle Domain. It keeps its identifier. A field left out is unchanged, also inside `match`. A change of `action` must also send `ports`, `methods`, and `path_patterns`.
 *
 * @see Anthropic\Services\Beta\Organization\ClaudeTag\Bundles\DomainsService::update()
 *
 * @phpstan-import-type BetaClaudeTagBundleDomainActionShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\BetaClaudeTagBundleDomainAction
 * @phpstan-import-type BetaClaudeTagBundleDomainMatchUpdateShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\BetaClaudeTagBundleDomainMatchUpdate
 * @phpstan-import-type BetaClaudeTagBundleDomainActionVariants from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\BetaClaudeTagBundleDomainAction
 *
 * @phpstan-type DomainUpdateParamsShape = array{
 *   bundleID: string,
 *   action?: BetaClaudeTagBundleDomainActionShape|null,
 *   match?: null|BetaClaudeTagBundleDomainMatchUpdate|BetaClaudeTagBundleDomainMatchUpdateShape,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class DomainUpdateParams implements BaseModel
{
    /** @use SdkModel<DomainUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The Bundle's identifier, starting with `capp_`.
     */
    #[Required]
    public string $bundleID;

    /**
     * What happens to those requests.
     *
     * @var BetaClaudeTagBundleDomainActionVariants|null $action
     */
    #[Optional(union: BetaClaudeTagBundleDomainAction::class)]
    public BetaClaudeTagBundleDomainAllow|BetaClaudeTagBundleDomainBlock|null $action;

    /**
     * The requests to cover.
     */
    #[Optional]
    public ?BetaClaudeTagBundleDomainMatchUpdate $match;

    /**
     * This endpoint is in beta: requests must send `experimental-claude-tag-2026-10-21` in this header.
     *
     * @var list<string|value-of<AnthropicBeta>>|null $betas
     */
    #[Optional(list: AnthropicBeta::class)]
    public ?array $betas;

    /**
     * `new DomainUpdateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DomainUpdateParams::with(bundleID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DomainUpdateParams())->withBundleID(...)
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
     * @param BetaClaudeTagBundleDomainActionShape|null $action
     * @param BetaClaudeTagBundleDomainMatchUpdate|BetaClaudeTagBundleDomainMatchUpdateShape|null $match
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(
        string $bundleID,
        BetaClaudeTagBundleDomainAllow|array|BetaClaudeTagBundleDomainBlock|null $action = null,
        BetaClaudeTagBundleDomainMatchUpdate|array|null $match = null,
        ?array $betas = null,
    ): self {
        $self = new self;

        $self['bundleID'] = $bundleID;

        null !== $action && $self['action'] = $action;
        null !== $match && $self['match'] = $match;
        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * The Bundle's identifier, starting with `capp_`.
     */
    public function withBundleID(string $bundleID): self
    {
        $self = clone $this;
        $self['bundleID'] = $bundleID;

        return $self;
    }

    /**
     * What happens to those requests.
     *
     * @param BetaClaudeTagBundleDomainActionShape $action
     */
    public function withAction(
        BetaClaudeTagBundleDomainAllow|array|BetaClaudeTagBundleDomainBlock $action,
    ): self {
        $self = clone $this;
        $self['action'] = $action;

        return $self;
    }

    /**
     * The requests to cover.
     *
     * @param BetaClaudeTagBundleDomainMatchUpdate|BetaClaudeTagBundleDomainMatchUpdateShape $match
     */
    public function withMatch(
        BetaClaudeTagBundleDomainMatchUpdate|array $match
    ): self {
        $self = clone $this;
        $self['match'] = $match;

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
