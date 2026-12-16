<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization\Connectors;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\Connectors\RBACRoles\BetaConnectorRBACRole;
use Anthropic\Beta\Organization\Connectors\RBACRoles\RBACRoleListParams;
use Anthropic\Client;
use Anthropic\Core\Contracts\BaseResponse;
use Anthropic\Core\Exceptions\APIException;
use Anthropic\Core\Implementation\APICall;
use Anthropic\Core\Util;
use Anthropic\PageCursor;
use Anthropic\RequestOptions;
use Anthropic\ServiceContracts\Beta\Organization\Connectors\RBACRolesRawContract;

/**
 * @phpstan-import-type RequestOpts from \Anthropic\RequestOptions
 */
final class RBACRolesRawService implements RBACRolesRawContract
{
    // @phpstan-ignore-next-line
    /**
     * @internal
     */
    public function __construct(private Client $client) {}

    /**
     * @api
     *
     * List what each of the organization's RBAC Roles grants for one Connector.
     *
     * There is one entry per RBAC Role the organization has, whether or not the role grants
     * the connector, in the order the List RBAC Roles endpoint returns the roles. RBAC Roles
     * limit only members whose organization role is `managed`. Such a member may use the
     * connector when any RBAC Role they hold grants it, and the Connector's `enabled` switch
     * and `tool_policies` still apply. An organization with no RBAC Roles gets an empty
     * list. Read a role's `display_name` with the Get RBAC Role endpoint, which needs its
     * own scopes.
     *
     * An entry's `permission` is `unknown` when this endpoint did not determine that role's
     * access, because the role holds more permissions than this endpoint reads or was no
     * longer found when its permissions were read. Do not read `unknown` as `blocked`. Read
     * the page again, and if the value persists, list that role's permissions with the List
     * RBAC Role Permissions endpoint, which needs one of its own scopes, such as
     * `read:org_audit`.
     *
     * **Accepted credentials:** an Admin API key with the `read:connectors` or `read:org_audit` scope, or a Compliance Access Key with the `read:compliance_org_data` scope. That scope is accepted only while the Compliance API is enabled.
     *
     * Every request must include the beta header `anthropic-beta: ce-connectors-2026-09-16`. A request without it returns `404`, exactly as if the endpoint did not exist. The Connectors API is in beta and is available to Claude Enterprise organizations only. It is not available to Claude Platform (Claude Console) organizations, or to organizations with HIPAA readiness enabled.
     *
     * @param string $connectorID Path param: ID of the Connector (prefixed `mcpsrv_`).
     * @param array{
     *   limit?: int,
     *   organizationID?: string|null,
     *   page?: string|null,
     *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>,
     * }|RBACRoleListParams $params
     * @param RequestOpts|null $requestOptions
     *
     * @return BaseResponse<PageCursor<BetaConnectorRBACRole>>
     *
     * @throws APIException
     */
    public function list(
        string $connectorID,
        array|RBACRoleListParams $params,
        RequestOptions|array|null $requestOptions = null,
    ): BaseResponse {
        [$parsed, $options] = RBACRoleListParams::parseRequest(
            $params,
            $requestOptions,
        );
        $query_params = array_flip(['limit', 'organizationID', 'page']);

        /** @var array<string,string> */
        $header_params = array_diff_key($parsed, $query_params);

        // @phpstan-ignore-next-line return.type
        return $this->client->request(
            method: 'get',
            path: ['v1/organizations/connectors/%1$s/rbac_roles', $connectorID],
            query: Util::array_transform_keys(
                array_intersect_key($parsed, $query_params),
                ['organizationID' => 'organization_id'],
            ),
            headers: Util::array_transform_keys(
                $header_params,
                ['betas' => 'anthropic-beta'],
            ),
            options: RequestOptions::parse(
                [
                    'extraHeaders' => [
                        'anthropic-beta' => 'ce-connectors-2026-09-16',
                    ],
                ],
                $options,
            )->withQualifiers(['beta' => 'true'])->withAPICall(
                new APICall(
                    name: 'anthropic.organization.connectors.rbac_roles.list',
                    route: '/v1/organizations/connectors/{connector_id}/rbac_roles',
                    query: ['limit', 'organization_id', 'page'],
                    attributes: [
                        'anthropic.organization.connector.id' => $connectorID,
                    ],
                ),
            ),
            convert: BetaConnectorRBACRole::class,
            page: PageCursor::class,
        );
    }
}
