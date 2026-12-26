<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization\ClaudeTag\Bundles;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\BetaCMEKNotRuledOutException;
use Anthropic\Beta\BetaCMEKOperationUnsupportedException;
use Anthropic\Beta\BetaCredentialAlreadyExistsException;
use Anthropic\Beta\BetaCredentialAuthRequiredException;
use Anthropic\Beta\BetaCredentialHostInUseException;
use Anthropic\Beta\BetaCredentialHostNotAllowedException;
use Anthropic\Beta\BetaCredentialHostRestrictedException;
use Anthropic\Beta\BetaCredentialLimitExceededException;
use Anthropic\Beta\BetaCredentialReadOnlyException;
use Anthropic\Beta\BetaRemoteSessionsNotEnabledException;
use Anthropic\Beta\Organization\ClaudeTag\APIKeyScopeMissingException;
use Anthropic\Beta\Organization\ClaudeTag\BundleAttachmentNotSupportedException;
use Anthropic\Beta\Organization\ClaudeTag\BundleOnCallException;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredential;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagDeletedBundleCredential;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\CredentialCreateParams;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\CredentialDeleteParams;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\CredentialListParams;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\CredentialRetrieveParams;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\CredentialUpdateParams;
use Anthropic\Beta\Organization\ClaudeTag\ClaudeTagCredentialsNotEnabledException;
use Anthropic\Beta\Organization\ClaudeTag\ClaudeTagWritesNotEnabledException;
use Anthropic\Beta\Organization\ClaudeTag\ComplianceConfigurationRestrictedException;
use Anthropic\Beta\Organization\ClaudeTag\OrganizationLevelScopedAPIKeyRequiredException;
use Anthropic\Beta\Organization\ClaudeTag\SlackChannelSetUpSettingsConflictException;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\APICall;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Organization\ClaudeTag\Bundles\CredentialsRawContract;

/**
 * @phpstan-import-type BetaClaudeTagBundleCredentialAuthParamShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialAuthParam
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 * @phpstan-import-type BetaClaudeTagBundleCredentialAuthUpdateShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialAuthUpdate
 */
final class CredentialsRawService implements CredentialsRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * Add a credential to a Bundle. Sessions that use the Bundle can then reach the credential's hosts and paths with any HTTP method. Claude Tag adds the credential to those requests. In an Anthropic-hosted environment, this does not apply to Claude's fetch tool or to API requests and Git operations on GitHub. The secret is not tried against the service, and no response returns it. The request can be sent again after a timeout or a 5xx: it returns 409 if the credential was stored.
     *
     * @param string $bundleID Path param: The Bundle's identifier, starting with `capp_`.
     * @param array{
     *   allowedHosts: list<string>,
     *   auth: BetaClaudeTagBundleCredentialAuthParamShape,
     *   displayName: string,
     *   pathPrefixes?: list<string>|null,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|CredentialCreateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaClaudeTagBundleCredential>
     *
     * @throws BundleAttachmentNotSupportedException
     * @throws BundleOnCallException
     * @throws BetaCMEKNotRuledOutException
     * @throws BetaCMEKOperationUnsupportedException
     * @throws BetaCredentialAuthRequiredException
     * @throws BetaCredentialHostNotAllowedException
     * @throws BetaCredentialHostRestrictedException
     * @throws BetaCredentialLimitExceededException
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws BetaRemoteSessionsNotEnabledException
     * @throws BetaCredentialAlreadyExistsException
     * @throws BetaCredentialHostInUseException
     * @throws APIException
     */
    public function create(
        string $bundleID,
        array|CredentialCreateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CredentialCreateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $header_params = ['betas' => 'anthropic-beta'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'v1/organizations/claude_tag/bundles/%1$s/credentials',
                $bundleID,
            ],
            headers: Util::array_transform_keys(
                array_intersect_key(
                    $parsed,
                    array_flip(array_keys($header_params)),
                ),
                $header_params,
            ),
            body: (object) array_diff_key(
                $parsed,
                array_flip(array_keys($header_params)),
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'experimental-claude-tag-2026-10-21',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withAPICall(
                new APICall(
                    name: 'anthropic.organization.claude_tag.bundles.credentials.create',
                    route: '/v1/organizations/claude_tag/bundles/{bundle_id}/credentials',
                    attributes: [
                        'anthropic.organization.claude_tag.bundle.id' => $bundleID,
                    ],
                    createdId: 'anthropic.organization.claude_tag.bundle.credential.id',
                ),
            ),
            convert: BetaClaudeTagBundleCredential::class,
        );
    }

    /**
     * @api
     *
     * Get one credential of a Bundle. No secret is returned.
     *
     * @param string $credentialID Path param: The credential's identifier, starting with `apc_`.
     * @param array{
     *   bundleID: string, betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>
     * }|CredentialRetrieveParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaClaudeTagBundleCredential>
     *
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws APIException
     */
    public function retrieve(
        string $credentialID,
        array|CredentialRetrieveParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CredentialRetrieveParams::parseRequest(
            $params,
            $requestOptions,
        );
        $bundleID = $parsed['bundleID'];
        unset($parsed['bundleID']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'v1/organizations/claude_tag/bundles/%1$s/credentials/%2$s',
                $bundleID,
                $credentialID,
            ],
            headers: Util::array_transform_keys(
                $parsed,
                ['betas' => 'anthropic-beta'],
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'experimental-claude-tag-2026-10-21',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withAPICall(
                new APICall(
                    name: 'anthropic.organization.claude_tag.bundles.credentials.retrieve',
                    route: '/v1/organizations/claude_tag/bundles/{bundle_id}/credentials/{credential_id}',
                    attributes: [
                        'anthropic.organization.claude_tag.bundle.id' => $bundleID,
                        'anthropic.organization.claude_tag.bundle.credential.id' => $credentialID,
                    ],
                ),
            ),
            convert: BetaClaudeTagBundleCredential::class,
        );
    }

    /**
     * @api
     *
     * Change a credential of a Bundle. It keeps its identifier. If any field is refused, no field is stored. A field left out is unchanged. You must include the secret if the update lets the credential match requests that it did not match before or changes a setting in `auth`. A credential whose `read_only` is true is changed in claude.ai.
     *
     * @param string $credentialID Path param: The credential's identifier, starting with `apc_`.
     * @param array{
     *   bundleID: string,
     *   allowedHosts?: list<string>,
     *   auth?: BetaClaudeTagBundleCredentialAuthUpdateShape,
     *   displayName?: string,
     *   pathPrefixes?: list<string>|null,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|CredentialUpdateParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaClaudeTagBundleCredential>
     *
     * @throws BundleAttachmentNotSupportedException
     * @throws BundleOnCallException
     * @throws BetaCMEKNotRuledOutException
     * @throws BetaCMEKOperationUnsupportedException
     * @throws BetaCredentialAuthRequiredException
     * @throws BetaCredentialHostNotAllowedException
     * @throws BetaCredentialHostRestrictedException
     * @throws BetaCredentialLimitExceededException
     * @throws BetaCredentialReadOnlyException
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws BetaRemoteSessionsNotEnabledException
     * @throws BetaCredentialAlreadyExistsException
     * @throws BetaCredentialHostInUseException
     * @throws SlackChannelSetUpSettingsConflictException
     * @throws APIException
     */
    public function update(
        string $credentialID,
        array|CredentialUpdateParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CredentialUpdateParams::parseRequest(
            $params,
            $requestOptions,
        );
        $bundleID = $parsed['bundleID'];
        unset($parsed['bundleID']);
        $header_params = ['betas' => 'anthropic-beta'];

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'post',
            path: [
                'v1/organizations/claude_tag/bundles/%1$s/credentials/%2$s',
                $bundleID,
                $credentialID,
            ],
            headers: Util::array_transform_keys(
                array_intersect_key(
                    $parsed,
                    array_flip(array_keys($header_params)),
                ),
                $header_params,
            ),
            body: (object) array_diff_key(
                array_diff_key($parsed, array_flip(array_keys($header_params))),
                array_flip(['bundleID']),
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'experimental-claude-tag-2026-10-21',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withAPICall(
                new APICall(
                    name: 'anthropic.organization.claude_tag.bundles.credentials.update',
                    route: '/v1/organizations/claude_tag/bundles/{bundle_id}/credentials/{credential_id}',
                    attributes: [
                        'anthropic.organization.claude_tag.bundle.id' => $bundleID,
                        'anthropic.organization.claude_tag.bundle.credential.id' => $credentialID,
                    ],
                ),
            ),
            convert: BetaClaudeTagBundleCredential::class,
        );
    }

    /**
     * @api
     *
     * List the credentials a Bundle holds, newest first by `created_at`. No secret is returned.
     *
     * @param string $bundleID Path param: The Bundle's identifier, starting with `capp_`.
     * @param array{
     *   limit?: int,
     *   page?: string,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|CredentialListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<BetaClaudeTagBundleCredential>>
     *
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws APIException
     */
    public function list(
        string $bundleID,
        array|CredentialListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CredentialListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(['limit', 'page']);

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: [
                'v1/organizations/claude_tag/bundles/%1$s/credentials',
                $bundleID,
            ],
            query: array_intersect_key($parsed, $query_params),
            headers: Util::array_transform_keys(
                $header_params,
                ['betas' => 'anthropic-beta'],
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'experimental-claude-tag-2026-10-21',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withAPICall(
                new APICall(
                    name: 'anthropic.organization.claude_tag.bundles.credentials.list',
                    route: '/v1/organizations/claude_tag/bundles/{bundle_id}/credentials',
                    query: ['limit', 'page'],
                    attributes: [
                        'anthropic.organization.claude_tag.bundle.id' => $bundleID,
                    ],
                ),
            ),
            convert: BetaClaudeTagBundleCredential::class,
            page: PageCursor::class,
        );
    }

    /**
     * @api
     *
     * Delete a credential and the access to hosts that it gave. Claude Tag stops sending it within about a minute. This does not revoke the secret at the service. You cannot undo a deletion.
     *
     * @param string $credentialID Path param: The credential's identifier, starting with `apc_`.
     * @param array{
     *   bundleID: string, betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>
     * }|CredentialDeleteParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<BetaClaudeTagDeletedBundleCredential>
     *
     * @throws BundleAttachmentNotSupportedException
     * @throws BundleOnCallException
     * @throws BetaCredentialReadOnlyException
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagCredentialsNotEnabledException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws SlackChannelSetUpSettingsConflictException
     * @throws APIException
     */
    public function delete(
        string $credentialID,
        array|CredentialDeleteParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = CredentialDeleteParams::parseRequest(
            $params,
            $requestOptions,
        );
        $bundleID = $parsed['bundleID'];
        unset($parsed['bundleID']);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'delete',
            path: [
                'v1/organizations/claude_tag/bundles/%1$s/credentials/%2$s',
                $bundleID,
                $credentialID,
            ],
            headers: Util::array_transform_keys(
                $parsed,
                ['betas' => 'anthropic-beta'],
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'experimental-claude-tag-2026-10-21',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withAPICall(
                new APICall(
                    name: 'anthropic.organization.claude_tag.bundles.credentials.delete',
                    route: '/v1/organizations/claude_tag/bundles/{bundle_id}/credentials/{credential_id}',
                    attributes: [
                        'anthropic.organization.claude_tag.bundle.id' => $bundleID,
                        'anthropic.organization.claude_tag.bundle.credential.id' => $credentialID,
                    ],
                ),
            ),
            convert: BetaClaudeTagDeletedBundleCredential::class,
        );
    }
}
