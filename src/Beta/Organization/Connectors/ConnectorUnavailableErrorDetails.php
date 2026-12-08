<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The connector cannot be enabled for the organization, through this API or in claude.ai: for example, the connector directory no longer lists it or does not offer it to the organization. Deny the Connector Request so that the members waiting on it are answered.
 *
 * @phpstan-type ConnectorUnavailableErrorDetailsShape = array{
 *   errorCode: 'connector_unavailable'
 * }
 */
final class ConnectorUnavailableErrorDetails implements BaseModel
{
    /** @use SdkModel<ConnectorUnavailableErrorDetailsShape> */
    use SdkModel;

    /** @var 'connector_unavailable' $errorCode */
    #[Required('error_code', type: new ConstantOf('connector_unavailable'))]
    public string $errorCode = 'connector_unavailable';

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
     * @param 'connector_unavailable' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
