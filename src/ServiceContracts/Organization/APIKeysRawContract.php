<?php

declare(strict_types=1);

namespace Anthropic\ServiceContracts\Organization;

use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Organization\APIKeyRequesterUnconfirmedException;
use Anthropic\Organization\APIKeys\APIKey;
use Anthropic\Organization\APIKeys\APIKeyListParams;
use Anthropic\Organization\APIKeys\APIKeyUpdateParams;
use Anthropic\Organization\APIKeys\DeletedAPIKey;
use Anthropic\Organization\APIKeys\OrgAPIKeyLimitExceededException;
use Anthropic\Organization\APIKeys\WorkspaceAPIKeyLimitExceededException;
use Anthropic\Page;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
interface APIKeysRawContract
{
    /**
     * @api
     *
     * @param string $apiKeyID ID of the API key.
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIKey>
     *
     * @throws APIException
     */
    public function retrieve(
        string $apiKeyID,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $apiKeyID ID of the API key.
     * @param array<string,mixed>|APIKeyUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<APIKey>
     *
     * @throws OrgAPIKeyLimitExceededException
     * @throws WorkspaceAPIKeyLimitExceededException
     * @throws APIKeyRequesterUnconfirmedException
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function update(
        string $apiKeyID,
        array|APIKeyUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param array<string,mixed>|APIKeyListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Page<APIKey>>
     *
     * @throws APIException
     */
    public function list(
        array|APIKeyListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;

    /**
     * @api
     *
     * @param string $apiKeyID ID of the API key.
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<DeletedAPIKey>
     *
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function delete(
        string $apiKeyID,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse;
}
