<?php

declare(strict_types=1);

namespace Anthropic\Services\Organization\Plugins;

use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\APICall;
use Anthropic\Core\Util;
use Anthropic\Organization\Plugins\InstallationSettings\DeletedPluginInstallationSetting;
use Anthropic\Organization\Plugins\InstallationSettings\InstallationSettingListParams;
use Anthropic\Organization\Plugins\InstallationSettings\InstallationSettingListParams\TargetType;
use Anthropic\Organization\Plugins\InstallationSettings\InstallationSettingRemoveParams;
use Anthropic\Organization\Plugins\InstallationSettings\InstallationSettingUpdateParams;
use Anthropic\Organization\Plugins\InstallationSettings\PluginInstallationSetting;
use Anthropic\Organization\Plugins\PluginInstallationPreference;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;
use Anthropic\ServiceContracts\Organization\Plugins\InstallationSettingsRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class InstallationSettingsRawService implements InstallationSettingsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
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
     * @param string $target Path param: The target whose setting is written: the literal `organization` for the Plugin's organization-wide setting, or an RBAC Group's ID (prefixed `rbac_group_`) for that group's own setting. Writing the `organization` target stops the Plugin from inheriting its marketplace's default, even when the value written equals that default.
     * @param array{
     *   pluginID: string,
     *   installationPreference: PluginInstallationPreference|value-of<PluginInstallationPreference>,
     * }|InstallationSettingUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PluginInstallationSetting>
     *
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function update(
        string $target,
        array|InstallationSettingUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = InstallationSettingUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $pluginID = $parsed['pluginID'];
        unset($parsed['pluginID']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'v1/organizations/plugins/%1$s/installation_settings/%2$s',
                $pluginID,
                $target,
            ],
            body: (object) array_diff_key($parsed, array_flip(['pluginID'])),
            options: $options->withAPICall(
                new APICall(
                    name: 'anthropic.organization.plugins.installation_settings.update',
                    route: '/v1/organizations/plugins/{plugin_id}/installation_settings/{target}',
                    attributes: [
                        'anthropic.organization.plugin.id' => $pluginID,
                        'anthropic.organization.plugin.installation_setting.id' => $target,
                    ],
                ),
            ),
            convert: PluginInstallationSetting::class,
        );
    }

    /**
     * @api
     *
     * List an organization-owned Plugin's installation settings, which say which
     * members it is for, most recently created first.
     *
     * The list holds the Plugin's own organization-wide setting (absent while the Plugin
     * inherits its marketplace's default) and each RBAC Group's own setting. A
     * member-owned Plugin has shares instead, so this path returns 404 for one.
     *
     * **Accepted credentials:** an Admin API key with the `read:plugins` or `read:org_audit` scope, or a Compliance Access Key with the `read:compliance_org_data` scope. That scope is accepted only while the Compliance API is enabled.
     *
     * **Rate limit:** 300 requests per minute for the organization the key was created in (the parent organization, if the key has no organization of its own), shared by all Plugins API `GET` and validation requests.
     *
     * The `anthropic-beta: ce-plugins-2026-09-01` header is accepted but not required. A request without it must send `anthropic-version`. The Plugins API is available to Claude Enterprise organizations only. It is not available to Claude Platform (Claude Console) organizations, or to organizations with HIPAA readiness enabled.
     *
     * @param string $pluginID ID of the Plugin (prefixed `plugin_`).
     * @param array{
     *   limit?: int,
     *   organizationID?: string|null,
     *   page?: string|null,
     *   targetType?: TargetType|value-of<TargetType>|null,
     * }|InstallationSettingListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<PluginInstallationSetting>>
     *
     * @throws APIException
     */
    public function list(
        string $pluginID,
        array|InstallationSettingListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = InstallationSettingListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'v1/organizations/plugins/%1$s/installation_settings',
                $pluginID,
            ],
            query: Util::array_transform_keys(
                $parsed,
                [
                    'organizationID' => 'organization_id',
                    'targetType' => 'target_type',
                ],
            ),
            options: $options->withAPICall(
                new APICall(
                    name: 'anthropic.organization.plugins.installation_settings.list',
                    route: '/v1/organizations/plugins/{plugin_id}/installation_settings',
                    query: ['limit', 'organization_id', 'page', 'target_type'],
                    attributes: [
                        'anthropic.organization.plugin.id' => $pluginID,
                    ],
                ),
            ),
            convert: PluginInstallationSetting::class,
            page: PageCursor::class,
        );
    }

    /**
     * @api
     *
     * Remove an organization-owned Plugin's own installation setting for the whole
     * organization or for one RBAC Group.
     *
     * Removing the `organization` target returns the Plugin to its marketplace's default
     * installation setting and leaves the groups' settings in place. Removing a group's
     * setting makes the group's members fall back to the Plugin's organization-wide setting
     * or to the settings of their other groups.
     *
     * A target that holds no setting of its own returns 404 (a Plugin that already inherits
     * its marketplace's default holds no `organization` setting), and so does a member-owned
     * Plugin.
     *
     * A removal counts as one of the Plugin's installation-setting writes: send all of those
     * writes one at a time. If several arrive for the same Plugin at the same time, the server
     * handles them one after another and can answer some of them with `503` and
     * `x-should-retry: true` instead of applying them; wait a second or two and send the
     * removal again. A `404` on the repeat means the setting is already gone.
     *
     * **Accepted credentials:** an Admin API key with the `write:plugins` scope.
     *
     * **Rate limit:** 60 requests per minute per organization, shared by all Plugins API requests that create, change, or delete something.
     *
     * The `anthropic-beta: ce-plugins-2026-09-01` header is accepted but not required. A request without it must send `anthropic-version`. The Plugins API is available to Claude Enterprise organizations only. It is not available to Claude Platform (Claude Console) organizations, or to organizations with HIPAA readiness enabled.
     *
     * @param string $target The target whose own setting is removed: the literal `organization` for the Plugin's organization-wide setting, or an RBAC Group's ID (prefixed `rbac_group_`) for that group's own setting. Removing the `organization` setting returns the Plugin to its marketplace's default.
     * @param array{pluginID: string}|InstallationSettingRemoveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DeletedPluginInstallationSetting>
     *
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function remove(
        string $target,
        array|InstallationSettingRemoveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = InstallationSettingRemoveParams::parseRequest(
            $params,
            $requestOptions,
        );
        $pluginID = $parsed['pluginID'];
        unset($parsed['pluginID']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: [
                'v1/organizations/plugins/%1$s/installation_settings/%2$s',
                $pluginID,
                $target,
            ],
            options: $options->withAPICall(
                new APICall(
                    name: 'anthropic.organization.plugins.installation_settings.remove',
                    route: '/v1/organizations/plugins/{plugin_id}/installation_settings/{target}',
                    attributes: [
                        'anthropic.organization.plugin.id' => $pluginID,
                        'anthropic.organization.plugin.installation_setting.id' => $target,
                    ],
                ),
            ),
            convert: DeletedPluginInstallationSetting::class,
        );
    }
}
