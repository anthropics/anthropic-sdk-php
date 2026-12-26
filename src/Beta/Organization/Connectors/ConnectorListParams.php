<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Beta\Organization\Connectors\ConnectorListParams\InstallationSource;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * List the organization's Connectors, the most recently added first.
 *
 * A Connector is a remote MCP server the organization has added for its members: from
 * the connector directory in claude.ai, as a custom connector by URL, by approving a
 * Connector Request, or added by Anthropic (see `created_by`). A removed connector is not
 * listed. `enabled` is the owner's on/off switch, and `tool_policies` are the most the
 * owner lets members allow for each tool, with `*` as the connector-wide default. What
 * each RBAC Role grants for a connector is on the List Connector RBAC Roles endpoint.
 *
 * **Accepted credentials:** an Admin API key with the `read:connectors` or `read:org_audit` scope, or a Compliance Access Key with the `read:compliance_org_data` scope. That scope is accepted only while the Compliance API is enabled.
 *
 * Every request must include the beta header `anthropic-beta: ce-connectors-2026-09-16`. A request without it returns `404`, exactly as if the endpoint did not exist. The Connectors API is in beta and is available to Claude Enterprise organizations only. It is not available to Claude Platform (Claude Console) organizations, or to organizations with HIPAA readiness enabled.
 *
 * @see Anthropic\Services\Beta\Organization\ConnectorsService::list()
 *
 * @phpstan-type ConnectorListParamsShape = array{
 *   createdAtGt?: \DateTimeInterface|null,
 *   createdAtGte?: \DateTimeInterface|null,
 *   createdAtLt?: \DateTimeInterface|null,
 *   createdAtLte?: \DateTimeInterface|null,
 *   directoryConnectorIDs?: list<string>|null,
 *   enabled?: bool|null,
 *   installationSource?: null|InstallationSource|value-of<InstallationSource>,
 *   limit?: int|null,
 *   organizationID?: string|null,
 *   page?: string|null,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class ConnectorListParams implements BaseModel
{
    /** @use SdkModel<ConnectorListParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * RFC 3339 timestamp bound; combine [gte], [gt], [lte], [lt].
     */
    #[Optional(nullable: true)]
    public ?\DateTimeInterface $createdAtGt;

    /**
     * RFC 3339 timestamp bound; combine [gte], [gt], [lte], [lt].
     */
    #[Optional(nullable: true)]
    public ?\DateTimeInterface $createdAtGte;

    /**
     * RFC 3339 timestamp bound; combine [gte], [gt], [lte], [lt].
     */
    #[Optional(nullable: true)]
    public ?\DateTimeInterface $createdAtLt;

    /**
     * RFC 3339 timestamp bound; combine [gte], [gt], [lte], [lt].
     */
    #[Optional(nullable: true)]
    public ?\DateTimeInterface $createdAtLte;

    /**
     * Only connectors added from these directory listings (prefixed `mcpd_`); at most 100.
     *
     * @var list<string>|null $directoryConnectorIDs
     */
    #[Optional(list: 'string', nullable: true)]
    public ?array $directoryConnectorIDs;

    /**
     * Only connectors whose `enabled` switch has this value.
     */
    #[Optional(nullable: true)]
    public ?bool $enabled;

    /**
     * Only connectors added this way: `directory` or `custom`.
     *
     * @var value-of<InstallationSource>|null $installationSource
     */
    #[Optional(enum: InstallationSource::class, nullable: true)]
    public ?string $installationSource;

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
     * @param list<string>|null $directoryConnectorIDs
     * @param InstallationSource|value-of<InstallationSource>|null $installationSource
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(
        ?\DateTimeInterface $createdAtGt = null,
        ?\DateTimeInterface $createdAtGte = null,
        ?\DateTimeInterface $createdAtLt = null,
        ?\DateTimeInterface $createdAtLte = null,
        ?array $directoryConnectorIDs = null,
        ?bool $enabled = null,
        InstallationSource|string|null $installationSource = null,
        ?int $limit = null,
        ?string $organizationID = null,
        ?string $page = null,
        ?array $betas = null,
    ): self {
        $self = new self;

        null !== $createdAtGt && $self['createdAtGt'] = $createdAtGt;
        null !== $createdAtGte && $self['createdAtGte'] = $createdAtGte;
        null !== $createdAtLt && $self['createdAtLt'] = $createdAtLt;
        null !== $createdAtLte && $self['createdAtLte'] = $createdAtLte;
        null !== $directoryConnectorIDs && $self['directoryConnectorIDs'] = $directoryConnectorIDs;
        null !== $enabled && $self['enabled'] = $enabled;
        null !== $installationSource && $self['installationSource'] = $installationSource;
        null !== $limit && $self['limit'] = $limit;
        null !== $organizationID && $self['organizationID'] = $organizationID;
        null !== $page && $self['page'] = $page;
        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * RFC 3339 timestamp bound; combine [gte], [gt], [lte], [lt].
     */
    public function withCreatedAtGt(?\DateTimeInterface $createdAtGt): self
    {
        $self = clone $this;
        $self['createdAtGt'] = $createdAtGt;

        return $self;
    }

    /**
     * RFC 3339 timestamp bound; combine [gte], [gt], [lte], [lt].
     */
    public function withCreatedAtGte(?\DateTimeInterface $createdAtGte): self
    {
        $self = clone $this;
        $self['createdAtGte'] = $createdAtGte;

        return $self;
    }

    /**
     * RFC 3339 timestamp bound; combine [gte], [gt], [lte], [lt].
     */
    public function withCreatedAtLt(?\DateTimeInterface $createdAtLt): self
    {
        $self = clone $this;
        $self['createdAtLt'] = $createdAtLt;

        return $self;
    }

    /**
     * RFC 3339 timestamp bound; combine [gte], [gt], [lte], [lt].
     */
    public function withCreatedAtLte(?\DateTimeInterface $createdAtLte): self
    {
        $self = clone $this;
        $self['createdAtLte'] = $createdAtLte;

        return $self;
    }

    /**
     * Only connectors added from these directory listings (prefixed `mcpd_`); at most 100.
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
     * Only connectors whose `enabled` switch has this value.
     */
    public function withEnabled(?bool $enabled): self
    {
        $self = clone $this;
        $self['enabled'] = $enabled;

        return $self;
    }

    /**
     * Only connectors added this way: `directory` or `custom`.
     *
     * @param InstallationSource|value-of<InstallationSource>|null $installationSource
     */
    public function withInstallationSource(
        InstallationSource|string|null $installationSource
    ): self {
        $self = clone $this;
        $self['installationSource'] = $installationSource;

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
