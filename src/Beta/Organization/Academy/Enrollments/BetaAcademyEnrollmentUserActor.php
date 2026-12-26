<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Academy\Enrollments;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The member whose enrollment this is.
 *
 * @phpstan-type BetaAcademyEnrollmentUserActorShape = array{
 *   emailAddress: string|null, type: 'user_actor', userID: string
 * }
 */
final class BetaAcademyEnrollmentUserActor implements BaseModel
{
    /** @use SdkModel<BetaAcademyEnrollmentUserActorShape> */
    use SdkModel;

    /** @var 'user_actor' $type */
    #[Required(type: new ConstantOf('user_actor'))]
    public string $type = 'user_actor';

    /**
     * The member's email address; null if they have no verified one.
     */
    #[Required('email_address')]
    public ?string $emailAddress;

    /**
     * Tagged ID of the user (`user_` prefix).
     */
    #[Required('user_id')]
    public string $userID;

    /**
     * `new BetaAcademyEnrollmentUserActor()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaAcademyEnrollmentUserActor::with(emailAddress: ..., userID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaAcademyEnrollmentUserActor())->withEmailAddress(...)->withUserID(...)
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
    public static function with(?string $emailAddress, string $userID): self
    {
        $self = new self;

        $self['emailAddress'] = $emailAddress;
        $self['userID'] = $userID;

        return $self;
    }

    /**
     * The member's email address; null if they have no verified one.
     */
    public function withEmailAddress(?string $emailAddress): self
    {
        $self = clone $this;
        $self['emailAddress'] = $emailAddress;

        return $self;
    }

    /**
     * @param 'user_actor' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * Tagged ID of the user (`user_` prefix).
     */
    public function withUserID(string $userID): self
    {
        $self = clone $this;
        $self['userID'] = $userID;

        return $self;
    }
}
