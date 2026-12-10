<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The organization enabled this connector earlier and has since removed it, and only an owner in claude.ai can enable it again, which approves the Connector Request.
 *
 * @phpstan-type ConnectorPreviouslyRemovedErrorDetailsShape = array{
 *   errorCode: 'connector_previously_removed'
 * }
 */
final class ConnectorPreviouslyRemovedErrorDetails implements BaseModel
{
    /** @use SdkModel<ConnectorPreviouslyRemovedErrorDetailsShape> */
    use SdkModel;

    /** @var 'connector_previously_removed' $errorCode */
    #[Required(
        'error_code',
        type: new ConstantOf('connector_previously_removed'),
    )]
    public string $errorCode = 'connector_previously_removed';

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
     * @param 'connector_previously_removed' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }
}
