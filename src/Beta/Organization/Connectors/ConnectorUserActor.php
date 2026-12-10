<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A member of the organization, by identity only: their user ID, name and
 * email address.
 *
 * @phpstan-type ConnectorUserActorShape = array{
 *   emailAddress: string|null,
 *   name: string|null,
 *   type: 'user_actor',
 *   userID: string,
 * }
 */
final class ConnectorUserActor implements BaseModel
{
    /** @use SdkModel<ConnectorUserActorShape> */
    use SdkModel;

    /**
     * Actor type. Always `user_actor`.
     *
     * @var 'user_actor' $type
     */
    #[Required(type: new ConstantOf('user_actor'))]
    public string $type = 'user_actor';

    /**
     * The member's email address; null if the account was deleted.
     */
    #[Required('email_address')]
    public ?string $emailAddress;

    /**
     * The member's full name; null if not set or the account was deleted.
     */
    #[Required]
    public ?string $name;

    /**
     * Tagged ID of the user (`user_` prefix).
     */
    #[Required('user_id')]
    public string $userID;

    /**
     * `new ConnectorUserActor()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ConnectorUserActor::with(emailAddress: ..., name: ..., userID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ConnectorUserActor())
     *   ->withEmailAddress(...)
     *   ->withName(...)
     *   ->withUserID(...)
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
    public static function with(
        ?string $emailAddress,
        ?string $name,
        string $userID,
    ): self {
        $self = new self;

        $self['emailAddress'] = $emailAddress;
        $self['name'] = $name;
        $self['userID'] = $userID;

        return $self;
    }

    /**
     * The member's email address; null if the account was deleted.
     */
    public function withEmailAddress(?string $emailAddress): self
    {
        $self = clone $this;
        $self['emailAddress'] = $emailAddress;

        return $self;
    }

    /**
     * The member's full name; null if not set or the account was deleted.
     */
    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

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
     * Tagged ID of the user (`user_` prefix).
     */
    public function withUserID(string $userID): self
    {
        $self = clone $this;
        $self['userID'] = $userID;

        return $self;
    }
}
