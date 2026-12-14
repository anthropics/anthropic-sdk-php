<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Organization;

use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Organization\PluginMarketplaces\PluginMarketplace;
use Anthropic\Organization\PluginMarketplaces\PluginMarketplaceListParams;
use Anthropic\Organization\PluginMarketplaces\PluginMarketplaceRetrieveParams;
use Anthropic\Organization\PluginMarketplaces\PluginMarketplaceUpdateParams;
use Anthropic\Organization\PluginMarketplaces\PluginMarketplaceValidateArchiveParams;
use Anthropic\Organization\PluginMarketplaces\PluginMarketplaceValidateRepositoryParams;
use Anthropic\Organization\PluginMarketplaces\PluginMarketplaceValidationReport;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;
use Anthropic\UnsupportedCharsetException;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface PluginMarketplacesRawContract
{
    /**
     * @api
     *
     * @param string $marketplaceID ID of the plugin marketplace (prefixed `marketplace_`).
     * @param array<string,mixed>|PluginMarketplaceRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PluginMarketplace>
     *
     * @throws APIException
     */
    public function retrieve(
        string $marketplaceID,
        array|PluginMarketplaceRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $marketplaceID ID of the plugin marketplace (prefixed `marketplace_`).
     * @param array<string,mixed>|PluginMarketplaceUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PluginMarketplace>
     *
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function update(
        string $marketplaceID,
        array|PluginMarketplaceUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|PluginMarketplaceListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<PluginMarketplace>>
     *
     * @throws APIException
     */
    public function list(
        array|PluginMarketplaceListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|PluginMarketplaceValidateArchiveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PluginMarketplaceValidationReport>
     *
     * @throws UnsupportedCharsetException
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function validateArchive(
        array|PluginMarketplaceValidateArchiveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|PluginMarketplaceValidateRepositoryParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PluginMarketplaceValidationReport>
     *
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function validateRepository(
        array|PluginMarketplaceValidateRepositoryParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
