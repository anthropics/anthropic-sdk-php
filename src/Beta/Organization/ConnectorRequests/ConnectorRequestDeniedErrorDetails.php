<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ConnectorRequests;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The Connector Request was denied and no member is waiting on it, so it cannot be approved. Enable the connector in claude.ai's settings, or remove any Connector Request Block and approve after a member asks again.
 *
 * @phpstan-type ConnectorRequestDeniedErrorDetailsShape = array{
 *   errorCode: 'connector_request_denied'
 * }
 */
final class ConnectorRequestDeniedErrorDetails implements BaseModel
{
    /** @use SdkModel<ConnectorRequestDeniedErrorDetailsShape> */
    use SdkModel;

    /** @var 'connector_request_denied' $errorCode */
    #[Required('error_code', type: new ConstantOf('connector_request_denied'))]
    public string $errorCode = 'connector_request_denied';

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
     * @param 'connector_request_denied' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
