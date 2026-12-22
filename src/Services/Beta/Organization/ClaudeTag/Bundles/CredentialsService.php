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
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialBasicAuthParam;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialBearerAuthParam;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthParam;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthUpdate;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthParam;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthUpdate;
use Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagDeletedBundleCredential;
use Anthropic\Beta\Organization\ClaudeTag\ClaudeTagCredentialsNotEnabledException;
use Anthropic\Beta\Organization\ClaudeTag\ClaudeTagWritesNotEnabledException;
use Anthropic\Beta\Organization\ClaudeTag\ComplianceConfigurationRestrictedException;
use Anthropic\Beta\Organization\ClaudeTag\OrganizationLevelScopedAPIKeyRequiredException;
use Anthropic\Beta\Organization\ClaudeTag\SlackChannelSetUpSettingsConflictException;
use Anthropic\Client;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Organization\ClaudeTag\Bundles\CredentialsContract;

/**
 * @phpstan-import-type BetaClaudeTagBundleCredentialAuthParamShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialAuthParam
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 * @phpstan-import-type BetaClaudeTagBundleCredentialAuthUpdateShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialAuthUpdate
 */
final class CredentialsService implements CredentialsContract
{
    /**
     * @api
     */
    public CredentialsRawService $raw;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new CredentialsRawService($client);
    }

    /**
     * @api
     *
     * Add a credential to a Bundle. Sessions that use the Bundle can then reach the credential's hosts and paths with any HTTP method. Claude Tag adds the credential to those requests. In an Anthropic-hosted environment, this does not apply to Claude's fetch tool or to API requests and Git operations on GitHub. The secret is not tried against the service, and no response returns it. The request can be sent again after a timeout or a 5xx: it returns 409 if the credential was stored.
     *
     * @param string $bundleID Path param: The Bundle's identifier, starting with `capp_`.
     * @param list<string> $allowedHosts Body param: The hosts to send the credential to. 1 to 100 entries. An entry is a hostname, or `*.` followed by a domain.
     * @param BetaClaudeTagBundleCredentialAuthParamShape $auth Body param: How the credential authenticates.
     * @param string $displayName Body param: A single-line name, up to 255 characters.
     * @param list<string>|null $pathPrefixes Body param: The starts of the paths to send the credential to. Up to 8 entries of up to 128 bytes, each starting with `/`. Null or an empty list allows every path.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `experimental-claude-tag-2026-10-21` in this header.
     * @param RequestOpts|null $requestOptions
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
        array $allowedHosts,
        BetaClaudeTagBundleCredentialBearerAuthParam|array|BetaClaudeTagBundleCredentialBasicAuthParam|BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthParam|BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthParam $auth,
        string $displayName,
        ?array $pathPrefixes = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): BetaClaudeTagBundleCredential {
        $params = Util::removeNulls(
            [
                'allowedHosts' => $allowedHosts,
                'auth' => $auth,
                'displayName' => $displayName,
                'pathPrefixes' => $pathPrefixes,
                'betas' => $betas,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->create($bundleID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Get one credential of a Bundle. No secret is returned.
     *
     * @param string $credentialID Path param: The credential's identifier, starting with `apc_`.
     * @param string $bundleID Path param: The Bundle's identifier, starting with `capp_`.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `experimental-claude-tag-2026-10-21` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws APIException
     */
    public function retrieve(
        string $credentialID,
        string $bundleID,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): BetaClaudeTagBundleCredential {
        $params = Util::removeNulls(
            ['bundleID' => $bundleID, 'betas' => $betas]
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->retrieve($credentialID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Change a credential of a Bundle. It keeps its identifier. If any field is refused, no field is stored. A field left out is unchanged. You must include the secret if the update lets the credential match requests that it did not match before or changes a setting in `auth`. A credential whose `read_only` is true is changed in claude.ai.
     *
     * @param string $credentialID Path param: The credential's identifier, starting with `apc_`.
     * @param string $bundleID Path param: The Bundle's identifier, starting with `capp_`.
     * @param list<string> $allowedHosts Body param: The hosts to send the credential to, as the whole list. 1 to 100 entries. An entry is a hostname, or `*.` followed by a domain.
     * @param BetaClaudeTagBundleCredentialAuthUpdateShape $auth Body param: How the credential authenticates. Its `type` must match the credential's. For `bearer` and `basic`, it replaces the whole object. For `gcp_service_account_key` and `oauth2_jwt_bearer`, a field left out is unchanged.
     * @param string $displayName Body param: A single-line name, up to 255 characters.
     * @param list<string>|null $pathPrefixes Body param: The starts of the paths to send the credential to, as the whole list. Up to 8 entries of up to 128 bytes, each starting with `/`. Null or an empty list allows every path.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `experimental-claude-tag-2026-10-21` in this header.
     * @param RequestOpts|null $requestOptions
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
        string $bundleID,
        ?array $allowedHosts = null,
        BetaClaudeTagBundleCredentialBearerAuthParam|array|BetaClaudeTagBundleCredentialBasicAuthParam|BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthUpdate|BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthUpdate|null $auth = null,
        ?string $displayName = null,
        ?array $pathPrefixes = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): BetaClaudeTagBundleCredential {
        $params = Util::removeNulls(
            [
                'bundleID' => $bundleID,
                'allowedHosts' => $allowedHosts,
                'auth' => $auth,
                'displayName' => $displayName,
                'pathPrefixes' => $pathPrefixes,
                'betas' => $betas,
            ],
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->update($credentialID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * List the credentials a Bundle holds, newest first by `created_at`. No secret is returned.
     *
     * @param string $bundleID Path param: The Bundle's identifier, starting with `capp_`.
     * @param int $limit Query param: Number of items to return per page, between 1 and 100. Defaults to 20.
     * @param string $page Query param: Opaque cursor from a previous response's `next_page`.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `experimental-claude-tag-2026-10-21` in this header.
     * @param RequestOpts|null $requestOptions
     *
     * @return PageCursor<BetaClaudeTagBundleCredential>
     *
     * @throws APIKeyScopeMissingException
     * @throws ClaudeTagWritesNotEnabledException
     * @throws ComplianceConfigurationRestrictedException
     * @throws OrganizationLevelScopedAPIKeyRequiredException
     * @throws APIException
     */
    public function list(
        string $bundleID,
        ?int $limit = null,
        ?string $page = null,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): PageCursor {
        $params = Util::removeNulls(
            ['limit' => $limit, 'page' => $page, 'betas' => $betas]
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->list($bundleID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }

    /**
     * @api
     *
     * Delete a credential and the access to hosts that it gave. Claude Tag stops sending it within about a minute. This does not revoke the secret at the service. You cannot undo a deletion.
     *
     * @param string $credentialID Path param: The credential's identifier, starting with `apc_`.
     * @param string $bundleID Path param: The Bundle's identifier, starting with `capp_`.
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas Header param: This endpoint is in beta: requests must send `experimental-claude-tag-2026-10-21` in this header.
     * @param RequestOpts|null $requestOptions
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
        string $bundleID,
        ?array $betas = null,
        RequestOptions|array|null $requestOptions = null,
    ): BetaClaudeTagDeletedBundleCredential {
        $params = Util::removeNulls(
            ['bundleID' => $bundleID, 'betas' => $betas]
        );

        // @phpstan-ignore-next-line argument.type
        $response = $this->raw->delete($credentialID, params: $params, requestOptions: $requestOptions);

        return $response->parse();
    }
}
