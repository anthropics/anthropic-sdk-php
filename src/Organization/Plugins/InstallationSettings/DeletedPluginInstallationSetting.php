<?php

declare(strict_types=1);

namespace Anthropic\Organization\Plugins\InstallationSettings;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;
use Anthropic\Organization\Plugins\PluginInstallationTarget;
use Anthropic\Organization\Plugins\PluginTargetOrganization;
use Anthropic\Organization\Plugins\PluginTargetRBACGroup;

/**
 * Confirmation that one target's installation setting was removed, naming
 * the Plugin and the target in place of an ID.
 *
 * @phpstan-import-type PluginInstallationTargetShape from \Anthropic\Organization\Plugins\PluginInstallationTarget
 * @phpstan-import-type PluginInstallationTargetVariants from \Anthropic\Organization\Plugins\PluginInstallationTarget
 *
 * @phpstan-type DeletedPluginInstallationSettingShape = array{
 *   pluginID: string,
 *   target: PluginInstallationTargetShape,
 *   type: 'plugin_installation_setting_deleted',
 * }
 */
final class DeletedPluginInstallationSetting implements BaseModel
{
    /** @use SdkModel<DeletedPluginInstallationSettingShape> */
    use SdkModel;

    /**
     * Always `plugin_installation_setting_deleted`.
     *
     * @var 'plugin_installation_setting_deleted' $type
     */
    #[Required(type: new ConstantOf('plugin_installation_setting_deleted'))]
    public string $type = 'plugin_installation_setting_deleted';

    /**
     * The Plugin's ID.
     */
    #[Required('plugin_id')]
    public string $pluginID;

    /**
     * Whose setting was removed.
     *
     * @var PluginInstallationTargetVariants $target
     */
    #[Required(union: PluginInstallationTarget::class)]
    public PluginTargetOrganization|PluginTargetRBACGroup $target;

    /**
     * `new DeletedPluginInstallationSetting()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DeletedPluginInstallationSetting::with(pluginID: ..., target: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DeletedPluginInstallationSetting())->withPluginID(...)->withTarget(...)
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
     * @param PluginInstallationTargetShape $target
     */
    public static function with(
        string $pluginID,
        PluginTargetOrganization|array|PluginTargetRBACGroup $target,
    ): self {
        $self = new self;

        $self['pluginID'] = $pluginID;
        $self['target'] = $target;

        return $self;
    }

    /**
     * The Plugin's ID.
     */
    public function withPluginID(string $pluginID): self
    {
        $self = clone $this;
        $self['pluginID'] = $pluginID;

        return $self;
    }

    /**
     * Whose setting was removed.
     *
     * @param PluginInstallationTargetShape $target
     */
    public function withTarget(
        PluginTargetOrganization|array|PluginTargetRBACGroup $target
    ): self {
        $self = clone $this;
        $self['target'] = $target;

        return $self;
    }

    /**
     * Always `plugin_installation_setting_deleted`.
     *
     * @param 'plugin_installation_setting_deleted' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
