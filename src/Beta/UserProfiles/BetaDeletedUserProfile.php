<?php

declare(strict_types=1);

namespace Anthropic\Beta\UserProfiles;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-type BetaDeletedUserProfileShape = array{
 *   id: string, type: 'user_profile_deleted', userProfileID: string
 * }
 */
final class BetaDeletedUserProfile implements BaseModel
{
    /** @use SdkModel<BetaDeletedUserProfileShape> */
    use SdkModel;

    /**
     * Object type. Always `user_profile_deleted`.
     *
     * @var 'user_profile_deleted' $type
     */
    #[Required(type: new ConstantOf('user_profile_deleted'))]
    public string $type = 'user_profile_deleted';

    /**
     * @deprecated Use `user_profile_id` instead; `id` always has the same value.
     *
     * Identifier of the deleted user profile, prefixed `uprof_`.
     */
    #[Required]
    public string $id;

    /**
     * Identifier of the deleted user profile, prefixed `uprof_`.
     */
    #[Required('user_profile_id')]
    public string $userProfileID;

    /**
     * `new BetaDeletedUserProfile()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaDeletedUserProfile::with(id: ..., userProfileID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaDeletedUserProfile())->withID(...)->withUserProfileID(...)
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
    public static function with(string $id, string $userProfileID): self
    {
        $self = new self;

        $self['id'] = $id;
        $self['userProfileID'] = $userProfileID;

        return $self;
    }

    /**
     * Identifier of the deleted user profile, prefixed `uprof_`.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * Object type. Always `user_profile_deleted`.
     *
     * @param 'user_profile_deleted' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * Identifier of the deleted user profile, prefixed `uprof_`.
     */
    public function withUserProfileID(string $userProfileID): self
    {
        $self = clone $this;
        $self['userProfileID'] = $userProfileID;

        return $self;
    }
}
