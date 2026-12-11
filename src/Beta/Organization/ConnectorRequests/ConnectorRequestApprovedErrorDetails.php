<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ConnectorRequests;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The Connector Request is already approved and no member is waiting on it, so it cannot be denied. Set a Connector Request Block if members should not be able to ask for the connector again.
 *
 * @phpstan-type ConnectorRequestApprovedErrorDetailsShape = array{
 *   errorCode: 'connector_request_approved'
 * }
 */
final class ConnectorRequestApprovedErrorDetails implements BaseModel
{
    /** @use SdkModel<ConnectorRequestApprovedErrorDetailsShape> */
    use SdkModel;

    /** @var 'connector_request_approved' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('connector_request_approved'),
    )]
    public string $errorCode = 'connector_request_approved';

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
     * @param 'connector_request_approved' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
