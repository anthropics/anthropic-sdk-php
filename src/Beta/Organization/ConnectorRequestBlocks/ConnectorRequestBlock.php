<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ConnectorRequestBlocks;

use Anthropic\Beta\Organization\Connectors\DirectoryConnector;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Stops the organization's members from asking for one directory connector. It has
 * no ID of its own and is addressed by `directory_connector.id`.
 *
 * @phpstan-import-type DirectoryConnectorShape from \Anthropic\Beta\Organization\Connectors\DirectoryConnector
 *
 * @phpstan-type ConnectorRequestBlockShape = array{
 *   createdAt: \DateTimeInterface,
 *   directoryConnector: DirectoryConnector|DirectoryConnectorShape,
 *   type: 'connector_request_block',
 * }
 */
final class ConnectorRequestBlock implements BaseModel
{
    /** @use SdkModel<ConnectorRequestBlockShape> */
    use SdkModel;

    /**
     * Object type. Always `connector_request_block`.
     *
     * @var 'connector_request_block' $type
     */
    #[Required(type: new ConstantOf('connector_request_block'))]
    public string $type = 'connector_request_block';

    /**
     * RFC 3339 datetime string: when the block was last set. Setting a block through this API when one is already present does not change it, and an owner who declines the connector with a block again in claude.ai moves it.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * The blocked directory connector. When the connector directory does not show the listing to the organization, only `id` is set.
     */
    #[Required('directory_connector')]
    public DirectoryConnector $directoryConnector;

    /**
     * `new ConnectorRequestBlock()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ConnectorRequestBlock::with(createdAt: ..., directoryConnector: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ConnectorRequestBlock())->withCreatedAt(...)->withDirectoryConnector(...)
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
     *
     * @param DirectoryConnector|DirectoryConnectorShape $directoryConnector
     */
    public static function with(
        \DateTimeInterface $createdAt,
        DirectoryConnector|array $directoryConnector,
    ): self {
        $self = new self;

        $self['createdAt'] = $createdAt;
        $self['directoryConnector'] = $directoryConnector;

        return $self;
    }

    /**
     * RFC 3339 datetime string: when the block was last set. Setting a block through this API when one is already present does not change it, and an owner who declines the connector with a block again in claude.ai moves it.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * The blocked directory connector. When the connector directory does not show the listing to the organization, only `id` is set.
     *
     * @param DirectoryConnector|DirectoryConnectorShape $directoryConnector
     */
    public function withDirectoryConnector(
        DirectoryConnector|array $directoryConnector
    ): self {
        $self = clone $this;
        $self['directoryConnector'] = $directoryConnector;

        return $self;
    }

    /**
     * Object type. Always `connector_request_block`.
     *
     * @param 'connector_request_block' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
