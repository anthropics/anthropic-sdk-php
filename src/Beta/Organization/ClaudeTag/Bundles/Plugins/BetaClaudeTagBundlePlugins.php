<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Plugins;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The Plugins a Bundle holds, which load in the sessions that can use the Bundle.
 *
 * @phpstan-type BetaClaudeTagBundlePluginsShape = array{
 *   bundleID: string, pluginIDs: list<string>, type: 'bundle_plugins'
 * }
 */
final class BetaClaudeTagBundlePlugins implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundlePluginsShape> */
    use SdkModel;

    /** @var 'bundle_plugins' $type */
    #[Required(type: new ConstantOf('bundle_plugins'))]
    public string $type = 'bundle_plugins';

    /**
     * The Bundle's identifier. Starts with `capp_`.
     */
    #[Required('bundle_id')]
    public string $bundleID;

    /**
     * The Plugins' identifiers, in the order the Bundle holds them. Each starts with `plugin_`, except that an entry added in claude.ai can have another form. Empty when it holds none.
     *
     * @var list<string> $pluginIDs
     */
    #[Required('plugin_ids', list: 'string')]
    public array $pluginIDs;

    /**
     * `new BetaClaudeTagBundlePlugins()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaClaudeTagBundlePlugins::with(bundleID: ..., pluginIDs: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaClaudeTagBundlePlugins())->withBundleID(...)->withPluginIDs(...)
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
     * @param list<string> $pluginIDs
     */
    public static function with(string $bundleID, array $pluginIDs): self
    {
        $self = new self;

        $self['bundleID'] = $bundleID;
        $self['pluginIDs'] = $pluginIDs;

        return $self;
    }

    /**
     * The Bundle's identifier. Starts with `capp_`.
     */
    public function withBundleID(string $bundleID): self
    {
        $self = clone $this;
        $self['bundleID'] = $bundleID;

        return $self;
    }

    /**
     * The Plugins' identifiers, in the order the Bundle holds them. Each starts with `plugin_`, except that an entry added in claude.ai can have another form. Empty when it holds none.
     *
     * @param list<string> $pluginIDs
     */
    public function withPluginIDs(array $pluginIDs): self
    {
        $self = clone $this;
        $self['pluginIDs'] = $pluginIDs;

        return $self;
    }

    /**
     * @param 'bundle_plugins' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
