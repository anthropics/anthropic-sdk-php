<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * An IAM role.
 *
 * @phpstan-type ManagedAgentsRoleActorShape = array{
 *   arn: string, roleID: string, type: 'role_actor'
 * }
 */
final class ManagedAgentsRoleActor implements BaseModel
{
    /** @use SdkModel<ManagedAgentsRoleActorShape> */
    use SdkModel;

    /** @var 'role_actor' $type */
    #[Required(type: new ConstantOf('role_actor'))]
    public string $type = 'role_actor';

    /**
     * The IAM role's ARN.
     */
    #[Required]
    public string $arn;

    /**
     * The IAM role's unique ID.
     */
    #[Required('role_id')]
    public string $roleID;

    /**
     * `new ManagedAgentsRoleActor()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsRoleActor::with(arn: ..., roleID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsRoleActor())->withARN(...)->withRoleID(...)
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
    public static function with(string $arn, string $roleID): self
    {
        $self = new self;

        $self['arn'] = $arn;
        $self['roleID'] = $roleID;

        return $self;
    }

    /**
     * The IAM role's ARN.
     */
    public function withARN(string $arn): self
    {
        $self = clone $this;
        $self['arn'] = $arn;

        return $self;
    }

    /**
     * The IAM role's unique ID.
     */
    public function withRoleID(string $roleID): self
    {
        $self = clone $this;
        $self['roleID'] = $roleID;

        return $self;
    }

    /**
     * @param 'role_actor' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
