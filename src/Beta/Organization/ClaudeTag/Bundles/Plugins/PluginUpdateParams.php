<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Plugins;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Replace the Plugins a Bundle holds. `plugin_ids` replaces the whole list, null or an empty list clears it, and leaving it out changes nothing. Each Plugin the update adds must be available to the organization; one the Bundle already holds can always be kept. The later of two updates wins. Some Bundles are managed in claude.ai, and an update of one returns 400.
 *
 * @see Anthropic\Services\Beta\Organization\ClaudeTag\Bundles\PluginsService::update()
 *
 * @phpstan-type PluginUpdateParamsShape = array{
 *   pluginIDs?: list<string>|null,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class PluginUpdateParams implements BaseModel
{
    /** @use SdkModel<PluginUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The Plugins the Bundle is to hold, which replace the whole list. Each one the update adds is an identifier starting with `plugin_`, and entries the Bundle already holds can be sent back as they are. At most 200 distinct entries when the update adds one. Null or an empty list clears it.
     *
     * @var list<string>|null $pluginIDs
     */
    #[Optional('plugin_ids', list: 'string', nullable: true)]
    public ?array $pluginIDs;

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
     * @param list<string>|null $pluginIDs
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(
        ?array $pluginIDs = null,
        ?array $betas = null,
    ): self {
        $self = new self;

        null !== $pluginIDs && $self['pluginIDs'] = $pluginIDs;
        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * The Plugins the Bundle is to hold, which replace the whole list. Each one the update adds is an identifier starting with `plugin_`, and entries the Bundle already holds can be sent back as they are. At most 200 distinct entries when the update adds one. Null or an empty list clears it.
     *
     * @param list<string>|null $pluginIDs
     */
    public function withPluginIDs(?array $pluginIDs): self
    {
        $self = clone $this;
        $self['pluginIDs'] = $pluginIDs;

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
