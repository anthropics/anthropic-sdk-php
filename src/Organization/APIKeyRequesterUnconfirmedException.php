<?php

declare(strict_types=1);

namespace Anthropic\Organization;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\PermissionDeniedException;
use Anthropic\Core\Util;

/**
 * The API could not confirm that this request came from your organization, so it refused a change to an API key. If you were updating an API key, the key did not change. If you were archiving a service account, it is archived, but some of its API keys are not. If you were removing a user, they are still a member, but they may be signed out and some of their API keys may be turned off. It is safe to send the same request again. If the error continues, contact Anthropic support and give them the `request_id` from this response.
 */
final class APIKeyRequesterUnconfirmedException extends PermissionDeniedException
{
    /** @var string */
    protected const DESC = 'Anthropic API Key Requester Unconfirmed Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'api_key_requester_unconfirmed'
     */
    public function getErrorCode(): string
    {
        return 'api_key_requester_unconfirmed';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): APIKeyRequesterUnconfirmedErrorDetails
    {
        $details = Conversion::coerce(
            APIKeyRequesterUnconfirmedErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof APIKeyRequesterUnconfirmedErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
