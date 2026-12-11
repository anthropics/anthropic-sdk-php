<?php

declare(strict_types=1);

namespace Anthropic;

use Anthropic\Core\Conversion;
use Anthropic\Core\Exceptions\AnthropicException;
use Anthropic\Core\Exceptions\PermissionDeniedException;
use Anthropic\Core\Util;

/**
 * The organization can only send requests that are billed to a customer through Linked billing. This request doesn't bill a user profile, or it bills one that's linked to the organization itself. Set `billing_policy.bill_to` to `"user_profile"` and name the customer's user profile in the `anthropic-user-profile-id` header.
 */
final class LinkedBillingRequiredException extends PermissionDeniedException
{
    /** @var string */
    protected const DESC = 'Anthropic Linked Billing Required Exception';

    /**
     * `error.details.error_code` from the response body.
     *
     * @return 'linked_billing_required'
     */
    public function getErrorCode(): string
    {
        return 'linked_billing_required';
    }

    /**
     * `error.details` from the response body.
     *
     * @throws AnthropicException
     */
    public function getDetails(): LinkedBillingRequiredErrorDetails
    {
        $details = Conversion::coerce(
            LinkedBillingRequiredErrorDetails::class,
            value: Util::dig(Util::dig($this->body, 'error'), 'details'),
        );

        if (!$details instanceof LinkedBillingRequiredErrorDetails) {
            throw new AnthropicException(
                'The response body has no `error.details` object.'
            );
        }

        return $details;
    }
}
