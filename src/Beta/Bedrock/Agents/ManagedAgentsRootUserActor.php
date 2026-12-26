<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The root user of an AWS account.
 *
 * @phpstan-type ManagedAgentsRootUserActorShape = array{
 *   arn: string, type: 'root_user_actor'
 * }
 */
final class ManagedAgentsRootUserActor implements BaseModel
{
    /** @use SdkModel<ManagedAgentsRootUserActorShape> */
    use SdkModel;

    /** @var 'root_user_actor' $type */
    #[Required(type: new ConstantOf('root_user_actor'))]
    public string $type = 'root_user_actor';

    /**
     * The root user's ARN.
     */
    #[Required]
    public string $arn;

    /**
     * `new ManagedAgentsRootUserActor()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsRootUserActor::with(arn: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsRootUserActor())->withARN(...)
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
    public static function with(string $arn): self
    {
        $self = new self;

        $self['arn'] = $arn;

        return $self;
    }

    /**
     * The root user's ARN.
     */
    public function withARN(string $arn): self
    {
        $self = clone $this;
        $self['arn'] = $arn;

        return $self;
    }

    /**
     * @param 'root_user_actor' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
