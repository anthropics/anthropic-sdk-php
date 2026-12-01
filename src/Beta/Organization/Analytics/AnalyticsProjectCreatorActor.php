<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Analytics;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The user who created the project, identified by user ID and email
 * address.
 *
 * @phpstan-type AnalyticsProjectCreatorActorShape = array{
 *   emailAddress: string, type: 'user_actor', userID: string
 * }
 */
final class AnalyticsProjectCreatorActor implements BaseModel
{
    /** @use SdkModel<AnalyticsProjectCreatorActorShape> */
    use SdkModel;

    /**
     * Actor type. Always `user_actor`.
     *
     * @var 'user_actor' $type
     */
    #[Required(type: new ConstantOf('user_actor'))]
    public string $type = 'user_actor';

    /**
     * Email address of the user
     */
    #[Required('email_address')]
    public string $emailAddress;

    /**
     * Tagged user identifier (e.g. `user_...`)
     */
    #[Required('user_id')]
    public string $userID;

    /**
     * `new AnalyticsProjectCreatorActor()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AnalyticsProjectCreatorActor::with(emailAddress: ..., userID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AnalyticsProjectCreatorActor())->withEmailAddress(...)->withUserID(...)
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
    public static function with(string $emailAddress, string $userID): self
    {
        $self = new self;

        $self['emailAddress'] = $emailAddress;
        $self['userID'] = $userID;

        return $self;
    }

    /**
     * Email address of the user
     */
    public function withEmailAddress(string $emailAddress): self
    {
        $self = clone $this;
        $self['emailAddress'] = $emailAddress;

        return $self;
    }

    /**
     * Actor type. Always `user_actor`.
     *
     * @param 'user_actor' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * Tagged user identifier (e.g. `user_...`)
     */
    public function withUserID(string $userID): self
    {
        $self = clone $this;
        $self['userID'] = $userID;

        return $self;
    }
}
