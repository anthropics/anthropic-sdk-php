<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\PluginMarketplaces;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\Plugins\PluginInstallationPreference;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Set the default installation setting of one of the organization's own plugin
 * marketplaces. Every Plugin in it without a setting of its own gets this default as
 * its organization-wide setting, including Plugins added later.
 *
 * Pass it as `default_installation_preference`. A member's personal marketplace
 * cannot be updated here (403).
 *
 * **Accepted credentials:** an Admin API key with the `write:plugins` scope.
 *
 * **Rate limit:** 60 requests per minute per organization, shared by all Plugins API requests that create, change, or delete something.
 *
 * The `anthropic-beta: ce-plugins-2026-09-01` header is accepted but not required. A request without it must send `anthropic-version`. The Plugins API is available to Claude Enterprise organizations only. It is not available to Claude Platform (Claude Console) organizations, or to organizations with HIPAA readiness enabled.
 *
 * @see Anthropic\Services\Beta\Organization\PluginMarketplacesService::update()
 *
 * @phpstan-type PluginMarketplaceUpdateParamsShape = array{
 *   defaultInstallationPreference: PluginInstallationPreference|value-of<PluginInstallationPreference>,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class PluginMarketplaceUpdateParams implements BaseModel
{
    /** @use SdkModel<PluginMarketplaceUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The organization-wide installation setting every Plugin in the marketplace without one of its own gets: one of `required`, `auto_install`, `available`, `not_available`. Once set it can be changed but not removed.
     *
     * @var value-of<PluginInstallationPreference> $defaultInstallationPreference
     */
    #[Required(
        'default_installation_preference',
        enum: PluginInstallationPreference::class,
    )]
    public string $defaultInstallationPreference;

    /**
     * Optional header to specify the beta version(s) you want to use.
     *
     * @var list<string|value-of<AnthropicBeta>>|null $betas
     */
    #[Optional(list: AnthropicBeta::class)]
    public ?array $betas;

    /**
     * `new PluginMarketplaceUpdateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * PluginMarketplaceUpdateParams::with(defaultInstallationPreference: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new PluginMarketplaceUpdateParams())->withDefaultInstallationPreference(...)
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
     * @param PluginInstallationPreference|value-of<PluginInstallationPreference> $defaultInstallationPreference
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(
        PluginInstallationPreference|string $defaultInstallationPreference,
        ?array $betas = null,
    ): self {
        $self = new self;

        $self['defaultInstallationPreference'] = $defaultInstallationPreference;

        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * The organization-wide installation setting every Plugin in the marketplace without one of its own gets: one of `required`, `auto_install`, `available`, `not_available`. Once set it can be changed but not removed.
     *
     * @param PluginInstallationPreference|value-of<PluginInstallationPreference> $defaultInstallationPreference
     */
    public function withDefaultInstallationPreference(
        PluginInstallationPreference|string $defaultInstallationPreference
    ): self {
        $self = clone $this;
        $self['defaultInstallationPreference'] = $defaultInstallationPreference;

        return $self;
    }

    /**
     * Optional header to specify the beta version(s) you want to use.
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
