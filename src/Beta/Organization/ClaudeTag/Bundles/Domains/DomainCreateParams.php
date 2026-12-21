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
 * Allow or block requests in the sessions that can use a Bundle. In an Anthropic-hosted environment, this does not apply to Claude's fetch tool or to API requests and Git operations on GitHub. A Bundle attached closer to the channel can override a block. Allowing a named host covers only `GET`, `HEAD`, and `OPTIONS` by default and stops other methods that only the environment allowed. The request can be sent again after a timeout or a 5xx: it returns 409 if the Bundle Domain was stored.
 *
 * @see Anthropic\Services\Beta\Organization\ClaudeTag\Bundles\DomainsService::create()
 *
 * @phpstan-import-type BetaClaudeTagBundleDomainActionShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\BetaClaudeTagBundleDomainAction
 * @phpstan-import-type BetaClaudeTagBundleDomainMatchParamShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\BetaClaudeTagBundleDomainMatchParam
 * @phpstan-import-type BetaClaudeTagBundleDomainActionVariants from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\BetaClaudeTagBundleDomainAction
 *
 * @phpstan-type DomainCreateParamsShape = array{
 *   action: BetaClaudeTagBundleDomainActionShape,
 *   match: BetaClaudeTagBundleDomainMatchParam|BetaClaudeTagBundleDomainMatchParamShape,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class DomainCreateParams implements BaseModel
{
    /** @use SdkModel<DomainCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * What happens to those requests.
     *
     * @var BetaClaudeTagBundleDomainActionVariants $action
     */
    #[Required(union: BetaClaudeTagBundleDomainAction::class)]
    public BetaClaudeTagBundleDomainAllow|BetaClaudeTagBundleDomainBlock $action;

    /**
     * The requests to cover.
     */
    #[Required]
    public BetaClaudeTagBundleDomainMatchParam $match;

    /**
     * This endpoint is in beta: requests must send `experimental-claude-tag-2026-10-21` in this header.
     *
     * @var list<string|value-of<AnthropicBeta>>|null $betas
     */
    #[Optional(list: AnthropicBeta::class)]
    public ?array $betas;

    /**
     * `new DomainCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DomainCreateParams::with(action: ..., match: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DomainCreateParams())->withAction(...)->withMatch(...)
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
     * @param BetaClaudeTagBundleDomainActionShape $action
     * @param BetaClaudeTagBundleDomainMatchParam|BetaClaudeTagBundleDomainMatchParamShape $match
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(
        BetaClaudeTagBundleDomainAllow|array|BetaClaudeTagBundleDomainBlock $action,
        BetaClaudeTagBundleDomainMatchParam|array $match,
        ?array $betas = null,
    ): self {
        $self = new self;

        $self['action'] = $action;
        $self['match'] = $match;

        null !== $betas && $self['betas'] = $betas;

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
     * @param BetaClaudeTagBundleDomainMatchParam|BetaClaudeTagBundleDomainMatchParamShape $match
     */
    public function withMatch(
        BetaClaudeTagBundleDomainMatchParam|array $match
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
