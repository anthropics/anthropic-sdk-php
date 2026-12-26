<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ConnectorRequests\Requesters;

use Anthropic\Beta\Organization\ConnectorRequests\ConnectorRequestResolvedBy;
use Anthropic\Beta\Organization\ConnectorRequests\ConnectorRequestStatus;
use Anthropic\Beta\Organization\ConnectorRequests\Requesters\BetaConnectorRequestRequester\Actor;
use Anthropic\Beta\Organization\Connectors\ConnectorAPIActor;
use Anthropic\Beta\Organization\Connectors\ConnectorUserActor;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * One member's request for the connector, listed under its Connector Request. A
 * member who asked again after a decision appears once per request. It has no ID.
 *
 * @phpstan-import-type ActorShape from \Anthropic\Beta\Organization\ConnectorRequests\Requesters\BetaConnectorRequestRequester\Actor
 * @phpstan-import-type ConnectorRequestResolvedByShape from \Anthropic\Beta\Organization\ConnectorRequests\ConnectorRequestResolvedBy
 * @phpstan-import-type ActorVariants from \Anthropic\Beta\Organization\ConnectorRequests\Requesters\BetaConnectorRequestRequester\Actor
 * @phpstan-import-type ConnectorRequestResolvedByVariants from \Anthropic\Beta\Organization\ConnectorRequests\ConnectorRequestResolvedBy
 *
 * @phpstan-type BetaConnectorRequestRequesterShape = array{
 *   actor: ActorShape,
 *   createdAt: \DateTimeInterface,
 *   directoryConnectorID: string,
 *   resolutionID: string|null,
 *   resolvedAt: \DateTimeInterface|null,
 *   resolvedBy: ConnectorRequestResolvedByShape|null,
 *   status: ConnectorRequestStatus|value-of<ConnectorRequestStatus>,
 *   type: 'connector_request_requester',
 * }
 */
final class BetaConnectorRequestRequester implements BaseModel
{
    /** @use SdkModel<BetaConnectorRequestRequesterShape> */
    use SdkModel;

    /**
     * Object type. Always `connector_request_requester`.
     *
     * @var 'connector_request_requester' $type
     */
    #[Required(type: new ConstantOf('connector_request_requester'))]
    public string $type = 'connector_request_requester';

    /**
     * The member who asked, as a `user_actor`.
     *
     * @var ActorVariants $actor
     */
    #[Required(union: Actor::class)]
    public ConnectorUserActor|ConnectorAPIActor $actor;

    /**
     * RFC 3339 datetime string: when the member asked.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * The Connector Request this entry belongs to: the directory connector's ID (prefixed `mcpd_`).
     */
    #[Required('directory_connector_id')]
    public string $directoryConnectorID;

    /**
     * Identifies the decision that answered this request (prefixed `rsln_`), as on a Connector Request's `resolution_id`, and null in the same cases.
     */
    #[Required('resolution_id')]
    public ?string $resolutionID;

    /**
     * RFC 3339 datetime string: when this request was decided; null while `pending`.
     */
    #[Required('resolved_at')]
    public ?\DateTimeInterface $resolvedAt;

    /**
     * Who decided this request, as on a Connector Request's `resolved_by`, and null in the same cases.
     *
     * @var ConnectorRequestResolvedByVariants|null $resolvedBy
     */
    #[Required('resolved_by', union: ConnectorRequestResolvedBy::class)]
    public ConnectorUserActor|ConnectorAPIActor|null $resolvedBy;

    /**
     * `pending` until this request is decided, then `approved` or `denied`.
     *
     * @var value-of<ConnectorRequestStatus> $status
     */
    #[Required(enum: ConnectorRequestStatus::class)]
    public string $status;

    /**
     * `new BetaConnectorRequestRequester()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaConnectorRequestRequester::with(
     *   actor: ...,
     *   createdAt: ...,
     *   directoryConnectorID: ...,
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
     * (new BetaConnectorRequestRequester())
     *   ->withActor(...)
     *   ->withCreatedAt(...)
     *   ->withDirectoryConnectorID(...)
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
     * @param ActorShape $actor
     * @param ConnectorRequestResolvedByShape|null $resolvedBy
     * @param ConnectorRequestStatus|value-of<ConnectorRequestStatus> $status
     */
    public static function with(
        ConnectorUserActor|array|ConnectorAPIActor $actor,
        \DateTimeInterface $createdAt,
        string $directoryConnectorID,
        ?string $resolutionID,
        ?\DateTimeInterface $resolvedAt,
        ConnectorUserActor|array|ConnectorAPIActor|null $resolvedBy,
        ConnectorRequestStatus|string $status,
    ): self {
        $self = new self;

        $self['actor'] = $actor;
        $self['createdAt'] = $createdAt;
        $self['directoryConnectorID'] = $directoryConnectorID;
        $self['resolutionID'] = $resolutionID;
        $self['resolvedAt'] = $resolvedAt;
        $self['resolvedBy'] = $resolvedBy;
        $self['status'] = $status;

        return $self;
    }

    /**
     * The member who asked, as a `user_actor`.
     *
     * @param ActorShape $actor
     */
    public function withActor(
        ConnectorUserActor|array|ConnectorAPIActor $actor
    ): self {
        $self = clone $this;
        $self['actor'] = $actor;

        return $self;
    }

    /**
     * RFC 3339 datetime string: when the member asked.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * The Connector Request this entry belongs to: the directory connector's ID (prefixed `mcpd_`).
     */
    public function withDirectoryConnectorID(string $directoryConnectorID): self
    {
        $self = clone $this;
        $self['directoryConnectorID'] = $directoryConnectorID;

        return $self;
    }

    /**
     * Identifies the decision that answered this request (prefixed `rsln_`), as on a Connector Request's `resolution_id`, and null in the same cases.
     */
    public function withResolutionID(?string $resolutionID): self
    {
        $self = clone $this;
        $self['resolutionID'] = $resolutionID;

        return $self;
    }

    /**
     * RFC 3339 datetime string: when this request was decided; null while `pending`.
     */
    public function withResolvedAt(?\DateTimeInterface $resolvedAt): self
    {
        $self = clone $this;
        $self['resolvedAt'] = $resolvedAt;

        return $self;
    }

    /**
     * Who decided this request, as on a Connector Request's `resolved_by`, and null in the same cases.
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
     * `pending` until this request is decided, then `approved` or `denied`.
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
     * Object type. Always `connector_request_requester`.
     *
     * @param 'connector_request_requester' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
