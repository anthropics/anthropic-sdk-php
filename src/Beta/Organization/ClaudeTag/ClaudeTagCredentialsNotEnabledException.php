<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\PermissionDeniedException;
use Anthropic\Core\Util;

/**
 * Bundle Credentials are not enabled for the organization. An organization owner can delete the credential in claude.ai.
 */
final class ClaudeTagCredentialsNotEnabledException extends PermissionDeniedException
{
    /** @var string */
    protected const DESC = 'Anthropic Claude Tag Credentials Not Enabled Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'claude_tag_credentials_not_enabled'
     */
    public function getErrorCode(): string
    {
        return 'claude_tag_credentials_not_enabled';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): ClaudeTagCredentialsNotEnabledErrorDetails
    {
        $details = Conversion::coerce(
            ClaudeTagCredentialsNotEnabledErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof ClaudeTagCredentialsNotEnabledErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
