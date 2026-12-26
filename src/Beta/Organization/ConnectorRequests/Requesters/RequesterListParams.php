<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ConnectorRequests\Requesters;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\ConnectorRequests\ConnectorRequestStatus;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * List the members who asked for one directory connector, one entry per request, newest
 * first.
 *
 * A member who asked again after a decision has one entry per request, and only current
 * members' requests are listed. The entries that one decision answered share its
 * `resolution_id`, so filter by `resolution_ids[]` to list the members one decision
 * answered. Returns `404` when no current member of the organization has asked for the
 * connector.
 *
 * **Accepted credentials:** an Admin API key with the `read:connectors` or `read:org_audit` scope, or a Compliance Access Key with the `read:compliance_org_data` scope. That scope is accepted only while the Compliance API is enabled.
 *
 * Every request must include the beta header `anthropic-beta: ce-connectors-2026-09-16`. A request without it returns `404`, exactly as if the endpoint did not exist. The Connectors API is in beta and is available to Claude Enterprise organizations only. It is not available to Claude Platform (Claude Console) organizations, or to organizations with HIPAA readiness enabled.
 *
 * @see Anthropic\Services\Beta\Organization\ConnectorRequests\RequestersService::list()
 *
 * @phpstan-type RequesterListParamsShape = array{
 *   actorIDs?: list<string>|null,
 *   limit?: int|null,
 *   organizationID?: string|null,
 *   page?: string|null,
 *   resolutionIDs?: list<string>|null,
 *   status?: list<ConnectorRequestStatus|value-of<ConnectorRequestStatus>>|null,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class RequesterListParams implements BaseModel
{
    /** @use SdkModel<RequesterListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * Only these members' requests (user IDs, prefixed `user_`); at most 100.
     *
     * @var list<string>|null $actorIDs
     */
    #[Optional(list: 'string', nullable: true)]
    public ?array $actorIDs;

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
     * Only the requests these decisions answered (`resolution_id` values, prefixed `rsln_`); at most 100.
     *
     * @var list<string>|null $resolutionIDs
     */
    #[Optional(list: 'string', nullable: true)]
    public ?array $resolutionIDs;

    /**
     * Only requests with these statuses. Omit for all.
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
     * @param list<string>|null $resolutionIDs
     * @param list<ConnectorRequestStatus|value-of<ConnectorRequestStatus>>|null $status
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(
        ?array $actorIDs = null,
        ?int $limit = null,
        ?string $organizationID = null,
        ?string $page = null,
        ?array $resolutionIDs = null,
        ?array $status = null,
        ?array $betas = null,
    ): self {
        $self = new self;

        null !== $actorIDs && $self['actorIDs'] = $actorIDs;
        null !== $limit && $self['limit'] = $limit;
        null !== $organizationID && $self['organizationID'] = $organizationID;
        null !== $page && $self['page'] = $page;
        null !== $resolutionIDs && $self['resolutionIDs'] = $resolutionIDs;
        null !== $status && $self['status'] = $status;
        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * Only these members' requests (user IDs, prefixed `user_`); at most 100.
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
     * Only the requests these decisions answered (`resolution_id` values, prefixed `rsln_`); at most 100.
     *
     * @param list<string>|null $resolutionIDs
     */
    public function withResolutionIDs(?array $resolutionIDs): self
    {
        $self = clone $this;
        $self['resolutionIDs'] = $resolutionIDs;

        return $self;
    }

    /**
     * Only requests with these statuses. Omit for all.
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
