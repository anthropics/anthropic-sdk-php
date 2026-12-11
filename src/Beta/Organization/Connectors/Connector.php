<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors;

use Anthropic\Beta\Organization\Connectors\Connector\CreatedBy;
use Anthropic\Beta\Organization\Connectors\Connector\InstallationSource;
use Anthropic\Beta\Organization\Connectors\Connector\UpdatedBy;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A remote MCP server the organization has added. `enabled` is false exactly when
 * `tool_policies` has a `*` entry of `blocked`, and `installation_source` is
 * `directory` exactly when `directory_connector` is set.
 *
 * @phpstan-import-type CreatedByShape from \Anthropic\Beta\Organization\Connectors\Connector\CreatedBy
 * @phpstan-import-type DirectoryConnectorShape from \Anthropic\Beta\Organization\Connectors\DirectoryConnector
 * @phpstan-import-type ConnectorToolPolicyShape from \Anthropic\Beta\Organization\Connectors\ConnectorToolPolicy
 * @phpstan-import-type UpdatedByShape from \Anthropic\Beta\Organization\Connectors\Connector\UpdatedBy
 * @phpstan-import-type CreatedByVariants from \Anthropic\Beta\Organization\Connectors\Connector\CreatedBy
 * @phpstan-import-type UpdatedByVariants from \Anthropic\Beta\Organization\Connectors\Connector\UpdatedBy
 *
 * @phpstan-type ConnectorShape = array{
 *   id: string,
 *   createdAt: \DateTimeInterface,
 *   createdBy: CreatedByShape|null,
 *   directoryConnector: null|DirectoryConnector|DirectoryConnectorShape,
 *   enabled: bool,
 *   installationSource: InstallationSource|value-of<InstallationSource>,
 *   managedAuth: bool,
 *   name: string|null,
 *   toolPolicies: list<ConnectorToolPolicy|ConnectorToolPolicyShape>,
 *   type: 'connector',
 *   updatedAt: \DateTimeInterface,
 *   updatedBy: UpdatedByShape|null,
 *   url: string|null,
 * }
 */
final class Connector implements BaseModel
{
    /** @use SdkModel<ConnectorShape> */
    use SdkModel;

    /**
     * Object type. Always `connector`.
     *
     * @var 'connector' $type
     */
    #[Required(type: new ConstantOf('connector'))]
    public string $type = 'connector';

    /**
     * Tagged ID of the connector (`mcpsrv_` prefix).
     */
    #[Required]
    public string $id;

    /**
     * RFC 3339 datetime string: when the organization added the connector.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * Who added the connector: a `user_actor` for a member, an `api_actor` for an Admin API key, or a `system_actor` for an automated Anthropic process (see its `service`). null when this is not known: a connector at the URL of one of the default connectors Anthropic adds to organizations, added before 2026-07-01 UTC, when either Anthropic or a member may have added it; or, rarely, one added by an account that no longer exists. A `user_actor`'s `name` and `email_address` are null once the person has left the organization or deleted their account.
     *
     * @var CreatedByVariants|null $createdBy
     */
    #[Required('created_by', union: CreatedBy::class)]
    public ConnectorUserActor|ConnectorAPIActor|ConnectorSystemActor|null $createdBy;

    /**
     * The directory listing the connector was added from; null for a custom connector.
     */
    #[Required('directory_connector')]
    public ?DirectoryConnector $directoryConnector;

    /**
     * The owner's on/off switch: false exactly when `tool_policies` has a `*` entry of `blocked`.
     */
    #[Required]
    public bool $enabled;

    /**
     * `directory` when added from a directory listing, otherwise `custom`.
     *
     * @var value-of<InstallationSource> $installationSource
     */
    #[Required('installation_source', enum: InstallationSource::class)]
    public string $installationSource;

    /**
     * Whether managed sign-in through the organization's identity provider is on.
     */
    #[Required('managed_auth')]
    public bool $managedAuth;

    /**
     * Display name; null when it cannot currently be read.
     */
    #[Required]
    public ?string $name;

    /**
     * The most the owner lets members allow for each tool. A tool without an entry is unrestricted; `*` comes first, then entries by `tool_name`, each name once.
     *
     * @var list<ConnectorToolPolicy> $toolPolicies
     */
    #[Required('tool_policies', list: ConnectorToolPolicy::class)]
    public array $toolPolicies;

    /**
     * RFC 3339 datetime string: when the connector's name, URL or other settings last changed. Setting a tool restriction alone does not change it.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * Who last changed the connector's own settings; null until someone has, or when the last change was Anthropic's. A `user_actor`'s `name` and `email_address` follow the same rule as on `created_by`.
     *
     * @var UpdatedByVariants|null $updatedBy
     */
    #[Required('updated_by', union: UpdatedBy::class)]
    public ConnectorUserActor|ConnectorAPIActor|null $updatedBy;

    /**
     * The origin (scheme://host[:port]) of the connector's URL, never its path or query; null when the stored URL has no publishable origin.
     */
    #[Required]
    public ?string $url;

    /**
     * `new Connector()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Connector::with(
     *   id: ...,
     *   createdAt: ...,
     *   createdBy: ...,
     *   directoryConnector: ...,
     *   enabled: ...,
     *   installationSource: ...,
     *   managedAuth: ...,
     *   name: ...,
     *   toolPolicies: ...,
     *   updatedAt: ...,
     *   updatedBy: ...,
     *   url: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Connector())
     *   ->withID(...)
     *   ->withCreatedAt(...)
     *   ->withCreatedBy(...)
     *   ->withDirectoryConnector(...)
     *   ->withEnabled(...)
     *   ->withInstallationSource(...)
     *   ->withManagedAuth(...)
     *   ->withName(...)
     *   ->withToolPolicies(...)
     *   ->withUpdatedAt(...)
     *   ->withUpdatedBy(...)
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
     *
     * @param CreatedByShape|null $createdBy
     * @param DirectoryConnector|DirectoryConnectorShape|null $directoryConnector
     * @param InstallationSource|value-of<InstallationSource> $installationSource
     * @param list<ConnectorToolPolicy|ConnectorToolPolicyShape> $toolPolicies
     * @param UpdatedByShape|null $updatedBy
     */
    public static function with(
        string $id,
        \DateTimeInterface $createdAt,
        ConnectorUserActor|array|ConnectorAPIActor|ConnectorSystemActor|null $createdBy,
        DirectoryConnector|array|null $directoryConnector,
        bool $enabled,
        InstallationSource|string $installationSource,
        bool $managedAuth,
        ?string $name,
        array $toolPolicies,
        \DateTimeInterface $updatedAt,
        ConnectorUserActor|array|ConnectorAPIActor|null $updatedBy,
        ?string $url,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['createdAt'] = $createdAt;
        $self['createdBy'] = $createdBy;
        $self['directoryConnector'] = $directoryConnector;
        $self['enabled'] = $enabled;
        $self['installationSource'] = $installationSource;
        $self['managedAuth'] = $managedAuth;
        $self['name'] = $name;
        $self['toolPolicies'] = $toolPolicies;
        $self['updatedAt'] = $updatedAt;
        $self['updatedBy'] = $updatedBy;
        $self['url'] = $url;

        return $self;
    }

    /**
     * Tagged ID of the connector (`mcpsrv_` prefix).
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * RFC 3339 datetime string: when the organization added the connector.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * Who added the connector: a `user_actor` for a member, an `api_actor` for an Admin API key, or a `system_actor` for an automated Anthropic process (see its `service`). null when this is not known: a connector at the URL of one of the default connectors Anthropic adds to organizations, added before 2026-07-01 UTC, when either Anthropic or a member may have added it; or, rarely, one added by an account that no longer exists. A `user_actor`'s `name` and `email_address` are null once the person has left the organization or deleted their account.
     *
     * @param CreatedByShape|null $createdBy
     */
    public function withCreatedBy(
        ConnectorUserActor|array|ConnectorAPIActor|ConnectorSystemActor|null $createdBy,
    ): self {
        $self = clone $this;
        $self['createdBy'] = $createdBy;

        return $self;
    }

    /**
     * The directory listing the connector was added from; null for a custom connector.
     *
     * @param DirectoryConnector|DirectoryConnectorShape|null $directoryConnector
     */
    public function withDirectoryConnector(
        DirectoryConnector|array|null $directoryConnector
    ): self {
        $self = clone $this;
        $self['directoryConnector'] = $directoryConnector;

        return $self;
    }

    /**
     * The owner's on/off switch: false exactly when `tool_policies` has a `*` entry of `blocked`.
     */
    public function withEnabled(bool $enabled): self
    {
        $self = clone $this;
        $self['enabled'] = $enabled;

        return $self;
    }

    /**
     * `directory` when added from a directory listing, otherwise `custom`.
     *
     * @param InstallationSource|value-of<InstallationSource> $installationSource
     */
    public function withInstallationSource(
        InstallationSource|string $installationSource
    ): self {
        $self = clone $this;
        $self['installationSource'] = $installationSource;

        return $self;
    }

    /**
     * Whether managed sign-in through the organization's identity provider is on.
     */
    public function withManagedAuth(bool $managedAuth): self
    {
        $self = clone $this;
        $self['managedAuth'] = $managedAuth;

        return $self;
    }

    /**
     * Display name; null when it cannot currently be read.
     */
    public function withName(?string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * The most the owner lets members allow for each tool. A tool without an entry is unrestricted; `*` comes first, then entries by `tool_name`, each name once.
     *
     * @param list<ConnectorToolPolicy|ConnectorToolPolicyShape> $toolPolicies
     */
    public function withToolPolicies(array $toolPolicies): self
    {
        $self = clone $this;
        $self['toolPolicies'] = $toolPolicies;

        return $self;
    }

    /**
     * Object type. Always `connector`.
     *
     * @param 'connector' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * RFC 3339 datetime string: when the connector's name, URL or other settings last changed. Setting a tool restriction alone does not change it.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * Who last changed the connector's own settings; null until someone has, or when the last change was Anthropic's. A `user_actor`'s `name` and `email_address` follow the same rule as on `created_by`.
     *
     * @param UpdatedByShape|null $updatedBy
     */
    public function withUpdatedBy(
        ConnectorUserActor|array|ConnectorAPIActor|null $updatedBy
    ): self {
        $self = clone $this;
        $self['updatedBy'] = $updatedBy;

        return $self;
    }

    /**
     * The origin (scheme://host[:port]) of the connector's URL, never its path or query; null when the stored URL has no publishable origin.
     */
    public function withURL(?string $url): self
    {
        $self = clone $this;
        $self['url'] = $url;

        return $self;
    }
}
