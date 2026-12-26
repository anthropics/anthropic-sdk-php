<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\RBACGroups;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-type DeletedRBACGroupShape = array{
 *   id: string, rbacGroupID: string, type: 'rbac_group_deleted'
 * }
 */
final class DeletedRBACGroup implements BaseModel
{
    /** @use SdkModel<DeletedRBACGroupShape> */
    use SdkModel;

    /**
     * Deleted object type.
     *
     * For RBAC Groups, this is always `"rbac_group_deleted"`.
     *
     * @var 'rbac_group_deleted' $type
     */
    #[Required(type: new ConstantOf('rbac_group_deleted'))]
    public string $type = 'rbac_group_deleted';

    /**
     * @deprecated Use `rbac_group_id` instead; `id` always has the same value.
     *
     * ID of the RBAC Group.
     */
    #[Required]
    public string $id;

    /**
     * ID of the RBAC Group.
     */
    #[Required('rbac_group_id')]
    public string $rbacGroupID;

    /**
     * `new DeletedRBACGroup()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DeletedRBACGroup::with(id: ..., rbacGroupID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DeletedRBACGroup())->withID(...)->withRBACGroupID(...)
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
     */
    public static function with(string $id, string $rbacGroupID): self
    {
        $self = new self;

        $self['id'] = $id;
        $self['rbacGroupID'] = $rbacGroupID;

        return $self;
    }

    /**
     * ID of the RBAC Group.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * ID of the RBAC Group.
     */
    public function withRBACGroupID(string $rbacGroupID): self
    {
        $self = clone $this;
        $self['rbacGroupID'] = $rbacGroupID;

        return $self;
    }

    /**
     * Deleted object type.
     *
     * For RBAC Groups, this is always `"rbac_group_deleted"`.
     *
     * @param 'rbac_group_deleted' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
