<?php

declare(strict_types=1);

namespace Anthropic;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The organization can only send requests that are billed to a customer through Linked billing. This request doesn't bill a user profile, or it bills one that's linked to the organization itself. Set `billing_policy.bill_to` to `"user_profile"` and name the customer's user profile in the `anthropic-user-profile-id` header.
 *
 * @phpstan-type LinkedBillingRequiredErrorDetailsShape = array{
 *   errorCode: 'linked_billing_required'
 * }
 */
final class LinkedBillingRequiredErrorDetails implements BaseModel
{
    /** @use SdkModel<LinkedBillingRequiredErrorDetailsShape> */
    use SdkModel;

    /** @var 'linked_billing_required' $errorCode */
    #[Required('error_code', type: new ConstantOf('linked_billing_required'))]
    public string $errorCode = 'linked_billing_required';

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
     * @param 'linked_billing_required' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
