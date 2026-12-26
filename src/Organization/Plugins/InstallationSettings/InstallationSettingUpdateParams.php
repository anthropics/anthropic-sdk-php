<?php

declare(strict_types=1);

namespace Anthropic\Organization\Plugins\InstallationSettings;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Organization\Plugins\PluginInstallationPreference;

/**
 * Set or change an organization-owned Plugin's installation setting for the whole
 * organization or for one RBAC Group.
 *
 * Writing the value a target already holds of its own changes nothing.
 *
 * A member-owned Plugin has shares instead of installation settings, so this path
 * returns 404 for one.
 *
 * Send a Plugin's installation-setting writes one at a time. If several writes for the
 * same Plugin arrive at the same time, the server handles them one after another and
 * can answer some of them with `503` instead of applying them. That `503` carries
 * `x-should-retry: true`, and the write is safe to repeat: wait a second or two, then
 * send it again.
 *
 * **Accepted credentials:** an Admin API key with the `write:plugins` scope.
 *
 * **Rate limit:** 60 requests per minute per organization, shared by all Plugins API requests that create, change, or delete something.
 *
 * The `anthropic-beta: ce-plugins-2026-09-01` header is accepted but not required. A request without it must send `anthropic-version`. The Plugins API is available to Claude Enterprise organizations only. It is not available to Claude Platform (Claude Console) organizations, or to organizations with HIPAA readiness enabled.
 *
 * @see Anthropic\Services\Organization\Plugins\InstallationSettingsService::update()
 *
 * @phpstan-type InstallationSettingUpdateParamsShape = array{
 *   pluginID: string,
 *   installationPreference: PluginInstallationPreference|value-of<PluginInstallationPreference>,
 * }
 */
final class InstallationSettingUpdateParams implements BaseModel
{
    /** @use SdkModel<InstallationSettingUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * ID of the Plugin (prefixed `plugin_`).
     */
    #[Required]
    public string $pluginID;

    /**
     * The installation setting the target is to hold for this Plugin: one of `required`, `auto_install`, `available`, `not_available`.
     *
     * @var value-of<PluginInstallationPreference> $installationPreference
     */
    #[Required(
        'installation_preference',
        enum: PluginInstallationPreference::class,
    )]
    public string $installationPreference;

    /**
     * `new InstallationSettingUpdateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * InstallationSettingUpdateParams::with(
     *   pluginID: ...,
     *   installationPreference: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new InstallationSettingUpdateParams())
     *   ->withPluginID(...)
     *   ->withInstallationPreference(...)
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
     * @param PluginInstallationPreference|value-of<PluginInstallationPreference> $installationPreference
     */
    public static function with(
        string $pluginID,
        PluginInstallationPreference|string $installationPreference,
    ): self {
        $self = new self;

        $self['pluginID'] = $pluginID;
        $self['installationPreference'] = $installationPreference;

        return $self;
    }

    /**
     * ID of the Plugin (prefixed `plugin_`).
     */
    public function withPluginID(string $pluginID): self
    {
        $self = clone $this;
        $self['pluginID'] = $pluginID;

        return $self;
    }

    /**
     * The installation setting the target is to hold for this Plugin: one of `required`, `auto_install`, `available`, `not_available`.
     *
     * @param PluginInstallationPreference|value-of<PluginInstallationPreference> $installationPreference
     */
    public function withInstallationPreference(
        PluginInstallationPreference|string $installationPreference
    ): self {
        $self = clone $this;
        $self['installationPreference'] = $installationPreference;

        return $self;
    }
}
