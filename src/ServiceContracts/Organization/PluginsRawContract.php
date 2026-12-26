<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Organization;

use Anthropic\CMEKKeyDisabledException;
use Anthropic\CMEKKeyNetworkBlockedException;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Organization\Plugins\DeletedPlugin;
use Anthropic\Organization\Plugins\Plugin;
use Anthropic\Organization\Plugins\PluginCreateParams;
use Anthropic\Organization\Plugins\PluginListParams;
use Anthropic\Organization\Plugins\PluginNameTakenException;
use Anthropic\Organization\Plugins\PluginRetrieveParams;
use Anthropic\Organization\Plugins\PluginUpdateParams;
use Anthropic\Organization\Plugins\RegistrationPendingException;
use Anthropic\Organization\Plugins\ScanFailedException;
use Anthropic\Organization\Plugins\ScanPendingException;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;
use Anthropic\SkillNameTakenException;
use Anthropic\UnsupportedCharsetException;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface PluginsRawContract
{
    /**
     * @api
     *
     * @param array<string,mixed>|PluginCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Plugin>
     *
     * @throws CMEKKeyDisabledException
     * @throws CMEKKeyNetworkBlockedException
     * @throws UnsupportedCharsetException
     * @throws SandboxEgressRestrictedException
     * @throws PluginNameTakenException
     * @throws SkillNameTakenException
     * @throws RegistrationPendingException
     * @throws APIException
     */
    public function create(
        array|PluginCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $pluginID ID of the Plugin (prefixed `plugin_`).
     * @param array<string,mixed>|PluginRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Plugin>
     *
     * @throws APIException
     */
    public function retrieve(
        string $pluginID,
        array|PluginRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $pluginID ID of the Plugin (prefixed `plugin_`).
     * @param array<string,mixed>|PluginUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Plugin>
     *
     * @throws CMEKKeyDisabledException
     * @throws CMEKKeyNetworkBlockedException
     * @throws ScanFailedException
     * @throws SandboxEgressRestrictedException
     * @throws ScanPendingException
     * @throws SkillNameTakenException
     * @throws APIException
     */
    public function update(
        string $pluginID,
        array|PluginUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|PluginListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<Plugin>>
     *
     * @throws APIException
     */
    public function list(
        array|PluginListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $pluginID ID of the Plugin (prefixed `plugin_`).
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DeletedPlugin>
     *
     * @throws CMEKKeyDisabledException
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function delete(
        string $pluginID,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
