<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization;

use Anthropic\Beta\Organization\APIKeys\APIKey;
use Anthropic\Beta\Organization\APIKeys\APIKeyListParams;
use Anthropic\Beta\Organization\APIKeys\APIKeyType;
use Anthropic\Beta\Organization\APIKeys\APIKeyUpdateParams;
use Anthropic\Beta\Organization\APIKeys\APIKeyUpdateParams\Status;
use Anthropic\Beta\Organization\APIKeys\DeletedAPIKey;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\APICall;
use Anthropic\Core\Util;
use Anthropic\Organization\APIKeyRequesterUnconfirmedException;
use Anthropic\Organization\APIKeys\OrgAPIKeyLimitExceededException;
use Anthropic\Organization\APIKeys\WorkspaceAPIKeyLimitExceededException;
use Anthropic\Page;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;
use Anthropic\ServiceContracts\Beta\Organization\APIKeysRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class APIKeysRawService implements APIKeysRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Get API Key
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
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/organizations/api_keys/%1$s', $apiKeyID],
            options: RequestOptions::parse($requestOptions)->withQualifiers(
                ['beta' => 'true']
            )->withAPICall(
                new APICall(
                    name: 'anthropic.organization.api_keys.retrieve',
                    route: '/v1/organizations/api_keys/{api_key_id}',
                    attributes: [
                        'anthropic.organization.api_key.id' => $apiKeyID,
                    ],
                ),
            ),
            convert: APIKey::class,
        );
    }

    /**
     * @api
     *
     * Update API Key
     *
     * @param string $apiKeyID ID of the API key.
     * @param array{
     *   name?: string|null, status?: Status|value-of<Status>|null
     * }|APIKeyUpdateParams $params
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
    ): BaseResponse {
        [$parsed, $options] = APIKeyUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/organizations/api_keys/%1$s', $apiKeyID],
            body: (object) $parsed,
            options: $options->withQualifiers(['beta' => 'true'])->withAPICall(
                new APICall(
                    name: 'anthropic.organization.api_keys.update',
                    route: '/v1/organizations/api_keys/{api_key_id}',
                    attributes: [
                        'anthropic.organization.api_key.id' => $apiKeyID,
                    ],
                ),
            ),
            convert: APIKey::class,
        );
    }

    /**
     * @api
     *
     * List API Keys
     *
     * @param array{
     *   afterID?: string,
     *   beforeID?: string,
     *   createdByUserID?: string|null,
     *   keyTypes?: list<APIKeyType|value-of<APIKeyType>>,
     *   limit?: int,
     *   principalIDs?: list<string>,
     *   status?: APIKeyListParams\Status|value-of<APIKeyListParams\Status>|null,
     *   workspaceID?: string|null,
     * }|APIKeyListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Page<APIKey>>
     *
     * @throws APIException
     */
    public function list(
        array|APIKeyListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = APIKeyListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/organizations/api_keys',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'afterID' => 'after_id',
                    'beforeID' => 'before_id',
                    'createdByUserID' => 'created_by_user_id',
                    'keyTypes' => 'key_types',
                    'principalIDs' => 'principal_ids',
                    'workspaceID' => 'workspace_id',
                ],
            ),
            options: $options->withQualifiers(['beta' => 'true'])->withAPICall(
                new APICall(
                    name: 'anthropic.organization.api_keys.list',
                    route: '/v1/organizations/api_keys',
                    query: [
                        'after_id',
                        'before_id',
                        'created_by_user_id',
                        'key_types',
                        'limit',
                        'principal_ids',
                        'status',
                        'workspace_id',
                    ],
                ),
            ),
            convert: APIKey::class,
            page: Page::class,
        );
    }

    /**
     * @api
     *
     * Only an Admin API key can be deleted. Archive any other API key instead.
     *
     * Requires an API key that acts as a user or service account.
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
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: ['v1/organizations/api_keys/%1$s', $apiKeyID],
            options: RequestOptions::parse($requestOptions)->withQualifiers(
                ['beta' => 'true']
            )->withAPICall(
                new APICall(
                    name: 'anthropic.organization.api_keys.delete',
                    route: '/v1/organizations/api_keys/{api_key_id}',
                    attributes: [
                        'anthropic.organization.api_key.id' => $apiKeyID,
                    ],
                ),
            ),
            convert: DeletedAPIKey::class,
        );
    }
}
