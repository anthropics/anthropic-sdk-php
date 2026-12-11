<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors\RBACRoles;

use Anthropic\Beta\Organization\Connectors\RBACRoles\BetaConnectorRBACRole\GrantedVia;
use Anthropic\Beta\Organization\Connectors\RBACRoles\BetaConnectorRBACRole\Permission;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * One of the organization's RBAC Roles paired with what it grants for the connector.
 * RBAC Roles limit only members whose organization role is `managed`, who can use the
 * connector when any RBAC Role they hold grants it, and the connector's `enabled`
 * switch and `tool_policies` still apply.
 *
 * @phpstan-type BetaConnectorRBACRoleShape = array{
 *   connectorID: string,
 *   grantedVia: null|GrantedVia|value-of<GrantedVia>,
 *   permission: Permission|value-of<Permission>,
 *   rbacRoleID: string,
 *   type: 'connector_rbac_role',
 * }
 */
final class BetaConnectorRBACRole implements BaseModel
{
    /** @use SdkModel<BetaConnectorRBACRoleShape> */
    use SdkModel;

    /**
     * Object type. Always `connector_rbac_role`.
     *
     * @var 'connector_rbac_role' $type
     */
    #[Required(type: new ConstantOf('connector_rbac_role'))]
    public string $type = 'connector_rbac_role';

    /**
     * Tagged ID of the connector (`mcpsrv_` prefix).
     */
    #[Required('connector_id')]
    public string $connectorID;

    /**
     * null when `permission` is `blocked` or `unknown`; otherwise `connector` when a tool-access grant of the role is on this connector or one of its tools, and `all_connectors` when only the role's grant on all connectors grants it. It says where a grant exists, not which grant set the level.
     *
     * @var value-of<GrantedVia>|null $grantedVia
     */
    #[Required('granted_via', enum: GrantedVia::class)]
    public ?string $grantedVia;

    /**
     * `allow` (members need not approve each tool call), `ask` (members approve tool calls), `blocked` (the role does not grant the connector), `custom` (the role grants some of the connector's tools individually) or `unknown` (this endpoint did not read the role's grants, because the role holds more permissions than this endpoint reads or was no longer found when its grants were read; list them with the List RBAC Role Permissions endpoint).
     *
     * @var value-of<Permission> $permission
     */
    #[Required(enum: Permission::class)]
    public string $permission;

    /**
     * Tagged ID of the RBAC Role (`rbac_role_` prefix), as the RBAC Roles endpoints list it.
     */
    #[Required('rbac_role_id')]
    public string $rbacRoleID;

    /**
     * `new BetaConnectorRBACRole()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaConnectorRBACRole::with(
     *   connectorID: ...,
     *   grantedVia: ...,
     *   permission: ...,
     *   rbacRoleID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaConnectorRBACRole())
     *   ->withConnectorID(...)
     *   ->withGrantedVia(...)
     *   ->withPermission(...)
     *   ->withRBACRoleID(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param GrantedVia|value-of<GrantedVia>|null $grantedVia
     * @param Permission|value-of<Permission> $permission
     */
    public static function with(
        string $connectorID,
        GrantedVia|string|null $grantedVia,
        Permission|string $permission,
        string $rbacRoleID,
    ): self {
        $self = new self;

        $self['connectorID'] = $connectorID;
        $self['grantedVia'] = $grantedVia;
        $self['permission'] = $permission;
        $self['rbacRoleID'] = $rbacRoleID;

        return $self;
    }

    /**
     * Tagged ID of the connector (`mcpsrv_` prefix).
     */
    public function withConnectorID(string $connectorID): self
    {
        $self = clone $this;
        $self['connectorID'] = $connectorID;

        return $self;
    }

    /**
     * null when `permission` is `blocked` or `unknown`; otherwise `connector` when a tool-access grant of the role is on this connector or one of its tools, and `all_connectors` when only the role's grant on all connectors grants it. It says where a grant exists, not which grant set the level.
     *
     * @param GrantedVia|value-of<GrantedVia>|null $grantedVia
     */
    public function withGrantedVia(GrantedVia|string|null $grantedVia): self
    {
        $self = clone $this;
        $self['grantedVia'] = $grantedVia;

        return $self;
    }

    /**
     * `allow` (members need not approve each tool call), `ask` (members approve tool calls), `blocked` (the role does not grant the connector), `custom` (the role grants some of the connector's tools individually) or `unknown` (this endpoint did not read the role's grants, because the role holds more permissions than this endpoint reads or was no longer found when its grants were read; list them with the List RBAC Role Permissions endpoint).
     *
     * @param Permission|value-of<Permission> $permission
     */
    public function withPermission(Permission|string $permission): self
    {
        $self = clone $this;
        $self['permission'] = $permission;

        return $self;
    }

    /**
     * Tagged ID of the RBAC Role (`rbac_role_` prefix), as the RBAC Roles endpoints list it.
     */
    public function withRBACRoleID(string $rbacRoleID): self
    {
        $self = clone $this;
        $self['rbacRoleID'] = $rbacRoleID;

        return $self;
    }

    /**
     * Object type. Always `connector_rbac_role`.
     *
     * @param 'connector_rbac_role' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
