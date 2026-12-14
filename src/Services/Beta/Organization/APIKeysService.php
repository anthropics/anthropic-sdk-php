<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization;

use Anthropic\Beta\Organization\APIKeys\APIKey;
use Anthropic\Beta\Organization\APIKeys\APIKeyType;
use Anthropic\Beta\Organization\APIKeys\APIKeyUpdateParams\Status;
use Anthropic\Beta\Organization\APIKeys\DeletedAPIKey;
use Anthropic\Client;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Util;
use Anthropic\Organization\APIKeyRequesterUnconfirmedException;
use Anthropic\Organization\APIKeys\OrgAPIKeyLimitExceededException;
use Anthropic\Organization\APIKeys\WorkspaceAPIKeyLimitExceededException;
use Anthropic\Page;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;
use Anthropic\ServiceContracts\Beta\Organization\APIKeysContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class APIKeysService implements APIKeysContract
{
    /**
     * @api
     */
    public APIKeysRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new APIKeysRawService($client);
    }

    /**
     * @api
     *
     * Get API Key
     *
     * @param string $apiKeyID ID of the API key.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIException
     */
    public function retrieve(
        string $apiKeyID,
        RequestOptions|array|null $requestOptions = null,
    ): APIKey {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($apiKeyID, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Update API Key
     *
     * @param string $apiKeyID ID of the API key.
     * @param string|null $name Name of the API key.
     * @param Status|value-of<Status>|null $status Status of the API key.
     * @param RequestOpts|null $requestOptions
     *
     * @throws OrgAPIKeyLimitExceededException
     * @throws WorkspaceAPIKeyLimitExceededException
     * @throws APIKeyRequesterUnconfirmedException
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function update(
        string $apiKeyID,
        ?string $name = null,
        Status|string|null $status = null,
        RequestOptions|array|null $requestOptions = null,
    ): APIKey {
        $params = Util::removeNulls(['name' => $name, 'status' => $status]);

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($apiKeyID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List API Keys
     *
     * @param string $afterID ID of the object to use as a cursor for pagination. When provided, returns the page of results immediately after this object.
     * @param string $beforeID ID of the object to use as a cursor for pagination. When provided, returns the page of results immediately before this object.
     * @param string|null $createdByUserID Filter by the ID of the User who created the object.
     * @param list<APIKeyType|value-of<APIKeyType>> $keyTypes Filter by type of API key. Admin API keys are listed only if you ask for them.
     * @param int $limit Number of items to return per page.
     *
     * Defaults to `20`. Ranges from `1` to `1000`.
     * @param list<string> $principalIDs Filter by the ID of the user or service account that the API key acts as.
     * An empty value matches the API keys that act as neither.
     * @param \Anthropic\Beta\Organization\APIKeys\APIKeyListParams\Status|value-of<\Anthropic\Beta\Organization\APIKeys\APIKeyListParams\Status>|null $status Filter by API key status.
     * @param string|null $workspaceID Filter by Workspace ID.
     * @param RequestOpts|null $requestOptions
     *
     * @return Page<APIKey>
     *
     * @throws APIException
     */
    public function list(
        ?string $afterID = null,
        ?string $beforeID = null,
        ?string $createdByUserID = null,
        ?array $keyTypes = null,
        ?int $limit = null,
        ?array $principalIDs = null,
        \Anthropic\Beta\Organization\APIKeys\APIKeyListParams\Status|string|null $status = null,
        ?string $workspaceID = null,
        RequestOptions|array|null $requestOptions = null,
    ): Page {
        $params = Util::removeNulls(
            [
                'afterID' => $afterID,
                'beforeID' => $beforeID,
                'createdByUserID' => $createdByUserID,
                'keyTypes' => $keyTypes,
                'limit' => $limit,
                'principalIDs' => $principalIDs,
                'status' => $status,
                'workspaceID' => $workspaceID,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list(params: $params, requestOptions: $requestOptions);

        return $response->parse();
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
     * @throws SandboxEgressRestrictedException
     * @throws APIException
     */
    public function delete(
        string $apiKeyID,
        RequestOptions|array|null $requestOptions = null,
    ): DeletedAPIKey {
        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($apiKeyID, requestOptions: $requestOptions);

        return $response->parse();
    }
}
