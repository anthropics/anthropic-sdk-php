<?php

declare(strict_types=1);

namespace Anthropic\Organization\Workspaces;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * An earlier delete of a user profile removed it from the Workspace, and a user profile can't be attached to that Workspace again. Create a new Workspace for the user profile.
 *
 * @phpstan-type UserProfileClearedErrorDetailsShape = array{
 *   errorCode: 'user_profile_cleared'
 * }
 */
final class UserProfileClearedErrorDetails implements BaseModel
{
    /** @use SdkModel<UserProfileClearedErrorDetailsShape> */
    use SdkModel;

    /** @var 'user_profile_cleared' $errorCode */
    #[Required('error_code', type: new ConstantOf('user_profile_cleared'))]
    public string $errorCode = 'user_profile_cleared';

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(): self
    {
        return new self;
    }

    /**
     * @param 'user_profile_cleared' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
