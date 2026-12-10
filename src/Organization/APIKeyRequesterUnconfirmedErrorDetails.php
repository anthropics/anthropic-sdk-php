<?php

declare(strict_types=1);

namespace Anthropic\Organization;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The API could not confirm that this request came from your organization, so it refused a change to an API key. If you were updating an API key, the key did not change. If you were archiving a service account, it is archived, but some of its API keys are not. If you were removing a user, they are still a member, but they may be signed out and some of their API keys may be turned off. It is safe to send the same request again. If the error continues, contact Anthropic support and give them the `request_id` from this response.
 *
 * @phpstan-type APIKeyRequesterUnconfirmedErrorDetailsShape = array{
 *   errorCode: 'api_key_requester_unconfirmed'
 * }
 */
final class APIKeyRequesterUnconfirmedErrorDetails implements BaseModel
{
    /** @use SdkModel<APIKeyRequesterUnconfirmedErrorDetailsShape> */
    use SdkModel;

    /** @var 'api_key_requester_unconfirmed' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('api_key_requester_unconfirmed'),
    )]
    public string $errorCode = 'api_key_requester_unconfirmed';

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
     * @param 'api_key_requester_unconfirmed' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
