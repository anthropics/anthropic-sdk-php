<?php

declare(strict_types=1);

namespace Anthropic\Services\Organization;

use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\ApiCallInfo;
use Anthropic\Core\Util;
use Anthropic\Organization\ChangeOutcomeUnknownException;
use Anthropic\Organization\ExternalKeys\ExternalKeyChangedException;
use Anthropic\Organization\ExternalKeys\ExternalKeyValidationFailedException;
use Anthropic\Organization\ExternalKeys\ExternalKeyValidationTimedOutException;
use Anthropic\Organization\Workspaces\BAAConfirmationRequiredException;
use Anthropic\Organization\Workspaces\DataResidencyCreateConfig;
use Anthropic\Organization\Workspaces\DataResidencyUpdateConfig;
use Anthropic\Organization\Workspaces\KeyProfileMismatchException;
use Anthropic\Organization\Workspaces\StorageAttachedDuringArchiveException;
use Anthropic\Organization\Workspaces\StorageProfileMismatchException;
use Anthropic\Organization\Workspaces\UserProfileClearedException;
use Anthropic\Organization\Workspaces\Workspace;
use Anthropic\Organization\Workspaces\WorkspaceCreatedIncompleteException;
use Anthropic\Organization\Workspaces\WorkspaceCreateParams;
use Anthropic\Organization\Workspaces\WorkspaceListParams;
use Anthropic\Organization\Workspaces\WorkspacePolicyViolationException;
use Anthropic\Organization\Workspaces\WorkspaceUpdateParams;
use Anthropic\Page;
use Anthropic\RequestOptions;
use Anthropic\SandboxEgressRestrictedException;
use Anthropic\ServiceContracts\Organization\WorkspacesRawContract;
use Anthropic\UserProfiles\UserProfileNotFoundException;

/**
 * @phpstan-import-type DataResidencyCreateConfigShape from \Anthropic\Organization\Workspaces\DataResidencyCreateConfig
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 * @phpstan-import-type DataResidencyUpdateConfigShape from \Anthropic\Organization\Workspaces\DataResidencyUpdateConfig
 */
final class WorkspacesRawService implements WorkspacesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Create Workspace
     *
     * @param array{
     *   name: string,
     *   dataResidency?: DataResidencyCreateConfig|DataResidencyCreateConfigShape|null,
     *   displayColor?: string|null,
     *   externalKeyID?: string|null,
     *   tags?: array<string,string>|null,
     *   userProfileID?: string|null,
     * }|WorkspaceCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Workspace>
     *
     * @throws ExternalKeyValidationFailedException
     * @throws ExternalKeyValidationTimedOutException
     * @throws KeyProfileMismatchException
     * @throws UserProfileNotFoundException
     * @throws WorkspacePolicyViolationException
     * @throws SandboxEgressRestrictedException
     * @throws ExternalKeyChangedException
     * @throws WorkspaceCreatedIncompleteException
     * @throws APIException
     */
    public function create(
        array|WorkspaceCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WorkspaceCreateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: 'v1/organizations/workspaces',
            body: (object) $parsed,
            options: $options->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.organization.workspaces.create',
                    route: '/v1/organizations/workspaces',
                    createdId: 'anthropic.organization.workspace.id',
                ),
            ),
            convert: Workspace::class,
        );
    }

    /**
     * @api
     *
     * Get Workspace
     *
     * @param string $workspaceID ID of the Workspace.
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Workspace>
     *
     * @throws APIException
     */
    public function retrieve(
        string $workspaceID,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/organizations/workspaces/%1$s', $workspaceID],
            options: RequestOptions::parse($requestOptions)->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.organization.workspaces.retrieve',
                    route: '/v1/organizations/workspaces/{workspace_id}',
                    attributes: [
                        'anthropic.organization.workspace.id' => $workspaceID,
                    ],
                ),
            ),
            convert: Workspace::class,
        );
    }

    /**
     * @api
     *
     * Update Workspace
     *
     * @param array{
     *   dataResidency?: DataResidencyUpdateConfig|DataResidencyUpdateConfigShape|null,
     *   displayColor?: string,
     *   externalKeyID?: string,
     *   name?: string,
     *   tags?: array<string,string|null>|null,
     *   userProfileID?: string,
     * }|WorkspaceUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Workspace>
     *
     * @throws BAAConfirmationRequiredException
     * @throws ExternalKeyValidationFailedException
     * @throws ExternalKeyValidationTimedOutException
     * @throws KeyProfileMismatchException
     * @throws StorageProfileMismatchException
     * @throws UserProfileClearedException
     * @throws UserProfileNotFoundException
     * @throws WorkspacePolicyViolationException
     * @throws SandboxEgressRestrictedException
     * @throws ExternalKeyChangedException
     * @throws ChangeOutcomeUnknownException
     * @throws APIException
     */
    public function update(
        string $workspaceID,
        array|WorkspaceUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WorkspaceUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/organizations/workspaces/%1$s', $workspaceID],
            body: (object) $parsed,
            options: $options->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.organization.workspaces.update',
                    route: '/v1/organizations/workspaces/{workspace_id}',
                    attributes: [
                        'anthropic.organization.workspace.id' => $workspaceID,
                    ],
                ),
            ),
            convert: Workspace::class,
        );
    }

    /**
     * @api
     *
     * List Workspaces
     *
     * @param array{
     *   afterID?: string,
     *   beforeID?: string,
     *   ids?: list<string>,
     *   includeArchived?: bool,
     *   includeDefault?: bool,
     *   limit?: int,
     *   userProfileIDs?: list<string>,
     * }|WorkspaceListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Page<Workspace>>
     *
     * @throws APIException
     */
    public function list(
        array|WorkspaceListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = WorkspaceListParams::parseRequest(
            $params,
            $requestOptions,
        );

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: 'v1/organizations/workspaces',
            query: Util::array_transform_keys(
                $parsed,
                [
                    'afterID' => 'after_id',
                    'beforeID' => 'before_id',
                    'includeArchived' => 'include_archived',
                    'includeDefault' => 'include_default',
                    'userProfileIDs' => 'user_profile_ids',
                ],
            ),
            options: $options->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.organization.workspaces.list',
                    route: '/v1/organizations/workspaces',
                    query: [
                        'after_id',
                        'before_id',
                        'ids',
                        'include_archived',
                        'include_default',
                        'limit',
                        'user_profile_ids',
                    ],
                ),
            ),
            convert: Workspace::class,
            page: Page::class,
        );
    }

    /**
     * @api
     *
     * Archive Workspace
     *
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<Workspace>
     *
     * @throws SandboxEgressRestrictedException
     * @throws StorageAttachedDuringArchiveException
     * @throws APIException
     */
    public function archive(
        string $workspaceID,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: ['v1/organizations/workspaces/%1$s/archive', $workspaceID],
            options: RequestOptions::parse($requestOptions)->withApiCall(
                new ApiCallInfo(
                    name: 'anthropic.organization.workspaces.archive',
                    route: '/v1/organizations/workspaces/{workspace_id}/archive',
                    attributes: [
                        'anthropic.organization.workspace.id' => $workspaceID,
                    ],
                ),
            ),
            convert: Workspace::class,
        );
    }
}
