<?php

declare(strict_types=1);

namespace Anthropic\Services\Organization;

use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\ApiCallInfo;
use Anthropic\Organization\ComplianceSettings\ComplianceAPIInUseException;
use Anthropic\Organization\ComplianceSettings\ComplianceSettingUpdateParams;
use Anthropic\Organization\ComplianceSettings\OrganizationComplianceSettings;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;
use Anthropic\ServiceContracts\Organization\ComplianceSettingsRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 * @phpstan-import-type ComplianceSettingsStateParamShape from \Anthropic\Organization\ComplianceSettings\ComplianceSettingsStateParam
 */
final class ComplianceSettingsRawService implements ComplianceSettingsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Retrieve your organization's Compliance Settings.
     *
     * Compliance Settings is a singleton resource: there is exactly one per
     * organization, addressed without an identifier. The `state` field reflects
     * whether the Compliance API is enabled. An organization with a parent
     * organization reads the state inherited from the parent's configuration.
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<OrganizationComplianceSettings>
     *
     * @throws APIException
     */
    public function retrieve(
        RequestOptions|array|null $requestOptions = null
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/organizations/compliance_settings',
            options: RequestOptions::parse($requestOptions)->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.organization.compliance_settings.retrieve',
                    route: '/v1/organizations/compliance_settings',
                ),
            ),
            convert: OrganizationComplianceSettings::class,
        );
    }

    /**
     * @api
     *
     * Update your organization's Compliance Settings.
     *
     * Setting `state` to `enabled` turns on the Compliance API and begins
     * capturing organization activity events. Setting it to `disabled` turns
     * both off. Access Transparency events are an exception: they are still
     * captured while the Compliance API is disabled, and the Compliance API
     * activity feed returns them once it is enabled again. `state` reflects
     * whether the Compliance API is enabled.
     *
     * A request that sets `state` to its current value succeeds and leaves the
     * resource unchanged. Automated provisioning never disables compliance
     * settings.
     *
     * A `disabled` request that would turn the Compliance API off can be refused
     * with a 400 error (`error_code` `compliance_api_in_use`) if the organization
     * has a feature that requires it. The error message says which feature.
     *
     * @param array{
     *   state: ComplianceSettingsStateParamShape
     * }|ComplianceSettingUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<OrganizationComplianceSettings>
     *
     * @throws ComplianceAPIInUseException
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function update(
        array|ComplianceSettingUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = ComplianceSettingUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'v1/organizations/compliance_settings',
            body: (object) $parsed,
            options: $options->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.organization.compliance_settings.update',
                    route: '/v1/organizations/compliance_settings',
                ),
            ),
            convert: OrganizationComplianceSettings::class,
        );
    }
}
