<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A connector's listing in the connector directory, embedded to identify a
 * Connector Request, a Connector Request Block or the listing a Connector was added
 * from. Not a resource of this API.
 *
 * @phpstan-type DirectoryConnectorShape = array{
 *   id: string,
 *   description: string|null,
 *   directoryURL: string|null,
 *   name: string|null,
 *   type: 'directory_connector',
 *   url: string|null,
 * }
 */
final class DirectoryConnector implements BaseModel
{
    /** @use SdkModel<DirectoryConnectorShape> */
    use SdkModel;

    /**
     * Object type. Always `directory_connector`.
     *
     * @var 'directory_connector' $type
     */
    #[Required(type: new ConstantOf('directory_connector'))]
    public string $type = 'directory_connector';

    /**
     * Tagged ID of the directory listing (`mcpd_` prefix). The same for every organization; distinct from the `mcpsrv_` ID an organization's enabled connector has.
     */
    #[Required]
    public string $id;

    /**
     * The listing's one-line description; null when the listing gives none, or once delisted.
     */
    #[Required]
    public ?string $description;

    /**
     * The listing's page in the connector directory on claude.ai; null when the listing has no page yet, or once delisted.
     */
    #[Required('directory_url')]
    public ?string $directoryURL;

    /**
     * The listing's display name as members see it; when the directory no longer lists the connector, the name it last gave it, or null.
     */
    #[Required]
    public ?string $name;

    /**
     * The origin (scheme://host[:port]) of the server's URL, never its path or query; null when the listing has no fixed URL (none, or one chosen at enable time), or once delisted.
     */
    #[Required]
    public ?string $url;

    /**
     * `new DirectoryConnector()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * DirectoryConnector::with(
     *   id: ...,
     *   description: ...,
     *   directoryURL: ...,
     *   name: ...,
     *   url: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new DirectoryConnector())
     *   ->withID(...)
     *   ->withDescription(...)
     *   ->withDirectoryURL(...)
     *   ->withName(...)
     *   ->withURL(...)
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
    public static function with(
        string $id,
        ?string $description,
        ?string $directoryURL,
        ?string $name,
        ?string $url,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['description'] = $description;
        $self['directoryURL'] = $directoryURL;
        $self['name'] = $name;
        $self['url'] = $url;

        return $self;
    }

    /**
     * Tagged ID of the directory listing (`mcpd_` prefix). The same for every organization; distinct from the `mcpsrv_` ID an organization's enabled connector has.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * The listing's one-line description; null when the listing gives none, or once delisted.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * The listing's page in the connector directory on claude.ai; null when the listing has no page yet, or once delisted.
     */
    public function withDirectoryURL(?string $directoryURL): self
    {
        $self = clone $this;
        $self['directoryURL'] = $directoryURL;

        return $self;
    }

    /**
     * The listing's display name as members see it; when the directory no longer lists the connector, the name it last gave it, or null.
     */
    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Object type. Always `directory_connector`.
     *
     * @param 'directory_connector' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * The origin (scheme://host[:port]) of the server's URL, never its path or query; null when the listing has no fixed URL (none, or one chosen at enable time), or once delisted.
     */
    public function withURL(?string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }
}
