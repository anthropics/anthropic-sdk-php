<?php

declare(strict_types=1);

namespace Anthropic\Organization\Workspaces;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\BadRequestException;
use Anthropic\Core\Util;

/**
 * An earlier delete of a user profile removed it from the Workspace, and a user profile can't be attached to that Workspace again. Create a new Workspace for the user profile.
 */
final class UserProfileClearedException extends BadRequestException
{
    /** @var string */
    protected const DESC = 'Anthropic User Profile Cleared Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'user_profile_cleared'
     */
    public function getErrorCode(): string
    {
        return 'user_profile_cleared';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): UserProfileClearedErrorDetails
    {
        $details = Conversion::coerce(
            UserProfileClearedErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof UserProfileClearedErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
