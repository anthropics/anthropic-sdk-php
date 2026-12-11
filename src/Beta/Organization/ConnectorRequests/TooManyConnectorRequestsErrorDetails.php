<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ConnectorRequests;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * There are more connector requests than this endpoint can read in one call, and retrying will not help. The message says which filter, if any, narrows the call.
 *
 * @phpstan-type TooManyConnectorRequestsErrorDetailsShape = array{
 *   errorCode: 'too_many_connector_requests'
 * }
 */
final class TooManyConnectorRequestsErrorDetails implements BaseModel
{
    /** @use SdkModel<TooManyConnectorRequestsErrorDetailsShape> */
    use SdkModel;

    /** @var 'too_many_connector_requests' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('too_many_connector_requests'),
    )]
    public string $errorCode = 'too_many_connector_requests';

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
     * @param 'too_many_connector_requests' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
