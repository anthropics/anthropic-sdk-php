<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * An IAM user.
 *
 * @phpstan-type ManagedAgentsIAMUserActorShape = array{
 *   arn: string, iamUserID: string, type: 'iam_user_actor'
 * }
 */
final class ManagedAgentsIAMUserActor implements BaseModel
{
    /** @use SdkModel<ManagedAgentsIAMUserActorShape> */
    use SdkModel;

    /** @var 'iam_user_actor' $type */
    #[Required(type: new ConstantOf('iam_user_actor'))]
    public string $type = 'iam_user_actor';

    /**
     * The IAM user's ARN at the time of the request. Renaming the user changes its ARN and not its ID.
     */
    #[Required]
    public string $arn;

    /**
     * The IAM user's unique ID.
     */
    #[Required('iam_user_id')]
    public string $iamUserID;

    /**
     * `new ManagedAgentsIAMUserActor()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsIAMUserActor::with(arn: ..., iamUserID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsIAMUserActor())->withARN(...)->withIAMUserID(...)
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
    public static function with(string $arn, string $iamUserID): self
    {
        $self = new self;

        $self['arn'] = $arn;
        $self['iamUserID'] = $iamUserID;

        return $self;
    }

    /**
     * The IAM user's ARN at the time of the request. Renaming the user changes its ARN and not its ID.
     */
    public function withARN(string $arn): self
    {
        $self = clone $this;
        $self['arn'] = $arn;

        return $self;
    }

    /**
     * The IAM user's unique ID.
     */
    public function withIAMUserID(string $iamUserID): self
    {
        $self = clone $this;
        $self['iamUserID'] = $iamUserID;

        return $self;
    }

    /**
     * @param 'iam_user_actor' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
