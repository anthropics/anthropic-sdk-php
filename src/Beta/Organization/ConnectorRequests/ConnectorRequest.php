<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ConnectorRequests;

use Anthropic\Beta\Organization\Connectors\ConnectorAPIActor;
use Anthropic\Beta\Organization\Connectors\ConnectorUserActor;
use Anthropic\Beta\Organization\Connectors\DirectoryConnector;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The requests the organization's current members made for one directory connector,
 * gathered into one object. It has no ID of its own and is addressed by
 * `directory_connector.id`.
 *
 * @phpstan-import-type DirectoryConnectorShape from \Anthropic\Beta\Organization\Connectors\DirectoryConnector
 * @phpstan-import-type ConnectorRequestResolvedByShape from \Anthropic\Beta\Organization\ConnectorRequests\ConnectorRequestResolvedBy
 * @phpstan-import-type ConnectorRequestResolvedByVariants from \Anthropic\Beta\Organization\ConnectorRequests\ConnectorRequestResolvedBy
 *
 * @phpstan-type ConnectorRequestShape = array{
 *   blocked: bool,
 *   connectorID: string|null,
 *   createdAt: \DateTimeInterface,
 *   directoryConnector: DirectoryConnector|DirectoryConnectorShape,
 *   latestRequestedAt: \DateTimeInterface,
 *   resolutionID: string|null,
 *   resolvedAt: \DateTimeInterface|null,
 *   resolvedBy: ConnectorRequestResolvedByShape|null,
 *   status: ConnectorRequestStatus|value-of<ConnectorRequestStatus>,
 *   type: 'connector_request',
 * }
 */
final class ConnectorRequest implements BaseModel
{
    /** @use SdkModel<ConnectorRequestShape> */
    use SdkModel;

    /**
     * Object type. Always `connector_request`.
     *
     * @var 'connector_request' $type
     */
    #[Required(type: new ConstantOf('connector_request'))]
    public string $type = 'connector_request';

    /**
     * Whether a Connector Request Block is set on the connector, so that members cannot ask for it.
     */
    #[Required]
    public bool $blocked;

    /**
     * ID of the organization's Connector for this listing (prefixed `mcpsrv_`), however it was added. null while the organization has none, including after it removed one.
     */
    #[Required('connector_id')]
    public ?string $connectorID;

    /**
     * RFC 3339 datetime string: when the earliest of its current requesters asked.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * The directory connector the members asked for.
     */
    #[Required('directory_connector')]
    public DirectoryConnector $directoryConnector;

    /**
     * RFC 3339 datetime string: when a member most recently asked.
     */
    #[Required('latest_requested_at')]
    public \DateTimeInterface $latestRequestedAt;

    /**
     * Identifies the decision that `status` reports (prefixed `rsln_`); the same on every requester that decision answered. null while `pending`, or when that decision was made before decisions had identifiers.
     */
    #[Required('resolution_id')]
    public ?string $resolutionID;

    /**
     * RFC 3339 datetime string: when the decision that `status` reports was made; null while `pending`.
     */
    #[Required('resolved_at')]
    public ?\DateTimeInterface $resolvedAt;

    /**
     * Who made the decision that `status` reports: an `api_actor` for an Admin API key, named even after the key is deleted, or a `user_actor` for an owner in claude.ai. null while `pending`, when the deciding owner has left the organization or deleted their account, or when Anthropic enabled the connector.
     *
     * @var ConnectorRequestResolvedByVariants|null $resolvedBy
     */
    #[Required('resolved_by', union: ConnectorRequestResolvedBy::class)]
    public ConnectorUserActor|ConnectorAPIActor|null $resolvedBy;

    /**
     * `pending` while any member is waiting for a decision; otherwise the most recent decision, `approved` or `denied`, whether made through this API or in claude.ai. It reports the requests, not whether the connector is enabled now.
     *
     * @var value-of<ConnectorRequestStatus> $status
     */
    #[Required(enum: ConnectorRequestStatus::class)]
    public string $status;

    /**
     * `new ConnectorRequest()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ConnectorRequest::with(
     *   blocked: ...,
     *   connectorID: ...,
     *   createdAt: ...,
     *   directoryConnector: ...,
     *   latestRequestedAt: ...,
     *   resolutionID: ...,
     *   resolvedAt: ...,
     *   resolvedBy: ...,
     *   status: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ConnectorRequest())
     *   ->withBlocked(...)
     *   ->withConnectorID(...)
     *   ->withCreatedAt(...)
     *   ->withDirectoryConnector(...)
     *   ->withLatestRequestedAt(...)
     *   ->withResolutionID(...)
     *   ->withResolvedAt(...)
     *   ->withResolvedBy(...)
     *   ->withStatus(...)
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
     * @param ConnectorRequestResolvedByShape|null $resolvedBy
     * @param ConnectorRequestStatus|value-of<ConnectorRequestStatus> $status
     */
    public static function with(
        bool $blocked,
        ?string $connectorID,
        \DateTimeInterface $createdAt,
        DirectoryConnector|array $directoryConnector,
        \DateTimeInterface $latestRequestedAt,
        ?string $resolutionID,
        ?\DateTimeInterface $resolvedAt,
        ConnectorUserActor|array|ConnectorAPIActor|null $resolvedBy,
        ConnectorRequestStatus|string $status,
    ): self {
        $self = new self;

        $self['blocked'] = $blocked;
        $self['connectorID'] = $connectorID;
        $self['createdAt'] = $createdAt;
        $self['directoryConnector'] = $directoryConnector;
        $self['latestRequestedAt'] = $latestRequestedAt;
        $self['resolutionID'] = $resolutionID;
        $self['resolvedAt'] = $resolvedAt;
        $self['resolvedBy'] = $resolvedBy;
        $self['status'] = $status;

        return $self;
    }

    /**
     * Whether a Connector Request Block is set on the connector, so that members cannot ask for it.
     */
    public function withBlocked(bool $blocked): self
    {
        $self = clone $this;
        $self['blocked'] = $blocked;

        return $self;
    }

    /**
     * ID of the organization's Connector for this listing (prefixed `mcpsrv_`), however it was added. null while the organization has none, including after it removed one.
     */
    public function withConnectorID(?string $connectorID): self
    {
        $self = clone $this;
        $self['connectorID'] = $connectorID;

        return $self;
    }

    /**
     * RFC 3339 datetime string: when the earliest of its current requesters asked.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * The directory connector the members asked for.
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
     * RFC 3339 datetime string: when a member most recently asked.
     */
    public function withLatestRequestedAt(
        \DateTimeInterface $latestRequestedAt
    ): self {
        $self = clone $this;
        $self['latestRequestedAt'] = $latestRequestedAt;

        return $self;
    }

    /**
     * Identifies the decision that `status` reports (prefixed `rsln_`); the same on every requester that decision answered. null while `pending`, or when that decision was made before decisions had identifiers.
     */
    public function withResolutionID(?string $resolutionID): self
    {
        $self = clone $this;
        $self['resolutionID'] = $resolutionID;

        return $self;
    }

    /**
     * RFC 3339 datetime string: when the decision that `status` reports was made; null while `pending`.
     */
    public function withResolvedAt(?\DateTimeInterface $resolvedAt): self
    {
        $self = clone $this;
        $self['resolvedAt'] = $resolvedAt;

        return $self;
    }

    /**
     * Who made the decision that `status` reports: an `api_actor` for an Admin API key, named even after the key is deleted, or a `user_actor` for an owner in claude.ai. null while `pending`, when the deciding owner has left the organization or deleted their account, or when Anthropic enabled the connector.
     *
     * @param ConnectorRequestResolvedByShape|null $resolvedBy
     */
    public function withResolvedBy(
        ConnectorUserActor|array|ConnectorAPIActor|null $resolvedBy
    ): self {
        $self = clone $this;
        $self['resolvedBy'] = $resolvedBy;

        return $self;
    }

    /**
     * `pending` while any member is waiting for a decision; otherwise the most recent decision, `approved` or `denied`, whether made through this API or in claude.ai. It reports the requests, not whether the connector is enabled now.
     *
     * @param ConnectorRequestStatus|value-of<ConnectorRequestStatus> $status
     */
    public function withStatus(ConnectorRequestStatus|string $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * Object type. Always `connector_request`.
     *
     * @param 'connector_request' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
