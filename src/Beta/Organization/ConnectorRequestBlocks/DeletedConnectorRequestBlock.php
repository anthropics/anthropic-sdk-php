<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ConnectorRequestBlocks;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-type DeletedConnectorRequestBlockShape = array{
 *   directoryConnectorID: string, type: 'connector_request_block_deleted'
 * }
 */
final class DeletedConnectorRequestBlock implements BaseModel
{
    /** @use SdkModel<DeletedConnectorRequestBlockShape> */
    use SdkModel;

    /**
     * Object type. Always `connector_request_block_deleted`.
     *
     * @var 'connector_request_block_deleted' $type
     */
    #[Required(type: new ConstantOf('connector_request_block_deleted'))]
    public string $type = 'connector_request_block_deleted';

    /**
     * The directory connector whose block was removed (prefixed `mcpd_`).
     */
    #[Required('directory_connector_id')]
    public string $directoryConnectorID;

    /**
     * `new DeletedConnectorRequestBlock()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DeletedConnectorRequestBlock::with(directoryConnectorID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DeletedConnectorRequestBlock())->withDirectoryConnectorID(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(string $directoryConnectorID): self
    {
        $self = new self;

        $self['directoryConnectorID'] = $directoryConnectorID;

        return $self;
    }

    /**
     * The directory connector whose block was removed (prefixed `mcpd_`).
     */
    public function withDirectoryConnectorID(string $directoryConnectorID): self
    {
        $self = clone $this;
        $self['directoryConnectorID'] = $directoryConnectorID;

        return $self;
    }

    /**
     * Object type. Always `connector_request_block_deleted`.
     *
     * @param 'connector_request_block_deleted' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
