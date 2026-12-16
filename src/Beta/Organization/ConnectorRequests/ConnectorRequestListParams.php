<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ConnectorRequests;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * List the organization's Connector Requests, the most recently requested first.
 *
 * A Connector Request gathers the requests that the organization's members make, in
 * claude.ai's connector directory, for one connector. There is one per directory connector
 * that a current member has asked for, identified by `directory_connector.id`, with no ID
 * of its own. Its `status` is `pending` while any member is waiting for a decision, and
 * otherwise reports the most recent decision, made through this API or by an owner in
 * claude.ai. When a member asks again after a decision, the same Connector Request
 * returns to `pending`. Only current members' requests count: when a member leaves,
 * their requests stop counting, and a Connector Request with no requester left is no
 * longer returned.
 *
 * Filters combine, and apply again on every page, so a Connector Request decided while
 * you page through `status[]=pending` drops out of later pages, and one asked for again
 * while you page can appear twice or be skipped. A recent decision or block change,
 * made through this API or in claude.ai, may not show in reads right away.
 *
 * **Accepted credentials:** an Admin API key with the `read:connectors` or `read:org_audit` scope, or a Compliance Access Key with the `read:compliance_org_data` scope. That scope is accepted only while the Compliance API is enabled.
 *
 * Every request must include the beta header `anthropic-beta: ce-connectors-2026-09-16`. A request without it returns `404`, exactly as if the endpoint did not exist. The Connectors API is in beta and is available to Claude Enterprise organizations only. It is not available to Claude Platform (Claude Console) organizations, or to organizations with HIPAA readiness enabled.
 *
 * @see Anthropic\Services\Beta\Organization\ConnectorRequestsService::list()
 *
 * @phpstan-type ConnectorRequestListParamsShape = array{
 *   actorIDs?: list<string>|null,
 *   directoryConnectorIDs?: list<string>|null,
 *   limit?: int|null,
 *   organizationID?: string|null,
 *   page?: string|null,
 *   status?: list<ConnectorRequestStatus|value-of<ConnectorRequestStatus>>|null,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class ConnectorRequestListParams implements BaseModel
{
    /** @use SdkModel<ConnectorRequestListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Only the Connector Requests these members asked for (user IDs, prefixed `user_`); at most 100.
     *
     * @var list<string>|null $actorIDs
     */
    #[Optional(list: 'string', nullable: true)]
    public ?array $actorIDs;

    /**
     * Only the Connector Requests for these directory connectors (prefixed `mcpd_`); at most 100.
     *
     * @var list<string>|null $directoryConnectorIDs
     */
    #[Optional(list: 'string', nullable: true)]
    public ?array $directoryConnectorIDs;

    /**
     * Page size; default 20, max 100.
     */
    #[Optional]
    public ?int $limit;

    /**
     * For a `read:compliance_org_data` or `read:org_audit` key created for all of a parent organization's linked organizations: a child organization of that parent to read instead of the organization the key was created in, given as the organization's UUID or its `org_`-prefixed ID. A value that is neither returns a 400; an organization that is not a child of the key's parent, or where the Connectors API is not available, returns a 404. Any other key may pass only its own organization's ID here; another organization returns a 404. A key with no organization of its own must always pass `organization_id`.
     */
    #[Optional(nullable: true)]
    public ?string $organizationID;

    /**
     * Opaque cursor from a previous response's `next_page`.
     */
    #[Optional(nullable: true)]
    public ?string $page;

    /**
     * Only Connector Requests with these statuses. Omit for all.
     *
     * @var list<value-of<ConnectorRequestStatus>>|null $status
     */
    #[Optional(list: ConnectorRequestStatus::class, nullable: true)]
    public ?array $status;

    /**
     * This endpoint is in beta: requests must send `ce-connectors-2026-09-16` in this header.
     *
     * @var list<string|value-of<AnthropicBeta>>|null $betas
     */
    #[Optional(list: AnthropicBeta::class)]
    public ?array $betas;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param list<string>|null $actorIDs
     * @param list<string>|null $directoryConnectorIDs
     * @param list<ConnectorRequestStatus|value-of<ConnectorRequestStatus>>|null $status
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(
        ?array $actorIDs = null,
        ?array $directoryConnectorIDs = null,
        ?int $limit = null,
        ?string $organizationID = null,
        ?string $page = null,
        ?array $status = null,
        ?array $betas = null,
    ): self {
        $self = new self;

        null !== $actorIDs && $self['actorIDs'] = $actorIDs;
        null !== $directoryConnectorIDs && $self['directoryConnectorIDs'] = $directoryConnectorIDs;
        null !== $limit && $self['limit'] = $limit;
        null !== $organizationID && $self['organizationID'] = $organizationID;
        null !== $page && $self['page'] = $page;
        null !== $status && $self['status'] = $status;
        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * Only the Connector Requests these members asked for (user IDs, prefixed `user_`); at most 100.
     *
     * @param list<string>|null $actorIDs
     */
    public function withActorIDs(?array $actorIDs): self
    {
        $self = clone $this;
        $self['actorIDs'] = $actorIDs;

        return $self;
    }

    /**
     * Only the Connector Requests for these directory connectors (prefixed `mcpd_`); at most 100.
     *
     * @param list<string>|null $directoryConnectorIDs
     */
    public function withDirectoryConnectorIDs(
        ?array $directoryConnectorIDs
    ): self {
        $self = clone $this;
        $self['directoryConnectorIDs'] = $directoryConnectorIDs;

        return $self;
    }

    /**
     * Page size; default 20, max 100.
     */
    public function withLimit(int $limit): self
    {
        $self = clone $this;
        $self['limit'] = $limit;

        return $self;
    }

    /**
     * For a `read:compliance_org_data` or `read:org_audit` key created for all of a parent organization's linked organizations: a child organization of that parent to read instead of the organization the key was created in, given as the organization's UUID or its `org_`-prefixed ID. A value that is neither returns a 400; an organization that is not a child of the key's parent, or where the Connectors API is not available, returns a 404. Any other key may pass only its own organization's ID here; another organization returns a 404. A key with no organization of its own must always pass `organization_id`.
     */
    public function withOrganizationID(?string $organizationID): self
    {
        $self = clone $this;
        $self['organizationID'] = $organizationID;

        return $self;
    }

    /**
     * Opaque cursor from a previous response's `next_page`.
     */
    public function withPage(?string $page): self
    {
        $self = clone $this;
        $self['page'] = $page;

        return $self;
    }

    /**
     * Only Connector Requests with these statuses. Omit for all.
     *
     * @param list<ConnectorRequestStatus|value-of<ConnectorRequestStatus>>|null $status
     */
    public function withStatus(?array $status): self
    {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * This endpoint is in beta: requests must send `ce-connectors-2026-09-16` in this header.
     *
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas
     */
    public function withBetas(array $betas): self
    {
        $self = clone $this;
        $self['betas'] = $betas;

        return $self;
    }
}
