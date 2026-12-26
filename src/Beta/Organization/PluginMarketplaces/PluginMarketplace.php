<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\PluginMarketplaces;

use Anthropic\Beta\Organization\PluginMarketplaces\PluginMarketplace\SyncStatus;
use Anthropic\Beta\Organization\Plugins\PluginInstallationPreference;
use Anthropic\Beta\Organization\Plugins\PluginOwner;
use Anthropic\Beta\Organization\Plugins\PluginOwnerOrganization;
use Anthropic\Beta\Organization\Plugins\PluginOwnerUser;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-import-type PluginOwnerShape from \Anthropic\Beta\Organization\Plugins\PluginOwner
 * @phpstan-import-type PluginOwnerVariants from \Anthropic\Beta\Organization\Plugins\PluginOwner
 *
 * @phpstan-type PluginMarketplaceShape = array{
 *   id: string,
 *   createdAt: \DateTimeInterface,
 *   defaultInstallationPreference: null|PluginInstallationPreference|value-of<PluginInstallationPreference>,
 *   lastSyncEndedAt: \DateTimeInterface|null,
 *   lastSyncReadSHA: string|null,
 *   name: string,
 *   owner: PluginOwnerShape,
 *   source: PluginMarketplaceSource|value-of<PluginMarketplaceSource>,
 *   syncStatus: null|SyncStatus|value-of<SyncStatus>,
 *   type: 'plugin_marketplace',
 * }
 */
final class PluginMarketplace implements BaseModel
{
    /** @use SdkModel<PluginMarketplaceShape> */
    use SdkModel;

    /**
     * Always `plugin_marketplace`.
     *
     * @var 'plugin_marketplace' $type
     */
    #[Required(type: new ConstantOf('plugin_marketplace'))]
    public string $type = 'plugin_marketplace';

    /**
     * The plugin marketplace's ID, prefixed `marketplace_`.
     */
    #[Required]
    public string $id;

    /**
     * RFC 3339.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * Organization plugin marketplace: the organization-wide setting every Plugin in it with no setting of its own gets. Null for a member's personal plugin marketplace. One of `required`, `auto_install`, `available`, `not_available`; a value this API does not yet name is returned as stored.
     *
     * @var value-of<PluginInstallationPreference>|null $defaultInstallationPreference
     */
    #[Required(
        'default_installation_preference',
        enum: PluginInstallationPreference::class,
    )]
    public ?string $defaultInstallationPreference;

    /**
     * RFC 3339. When the most recent synchronization attempt to finish did so, whatever its outcome; for a repository plugin marketplace no synchronization has run on yet, when it was created. Null for a plugin marketplace that is not synchronized from a repository.
     */
    #[Required('last_sync_ended_at')]
    public ?\DateTimeInterface $lastSyncEndedAt;

    /**
     * The commit the last synchronization attempt that reached the repository read, whether or not its content was then accepted (see `sync_status`); an attempt that ends `failed_auth` or `failed_transient` leaves it unchanged. Null until an attempt has first read the repository, and for a plugin marketplace that is not synchronized from a repository.
     */
    #[Required('last_sync_read_sha')]
    public ?string $lastSyncReadSHA;

    /**
     * Fixed for the plugin marketplace's lifetime.
     */
    #[Required]
    public string $name;

    /**
     * The organization, or the member whose personal plugin marketplace it is.
     *
     * @var PluginOwnerVariants $owner
     */
    #[Required(union: PluginOwner::class)]
    public PluginOwnerOrganization|PluginOwnerUser $owner;

    /**
     * Where the plugin marketplace's Plugins come from: `manual` when they are uploaded; `github`, `gitlab` or `public_git` when they are synchronized from the Git repository the owner connected, into which nothing can be uploaded; `directory` is Anthropic's own catalog, which this API does not list. A value this API does not yet name is returned as stored.
     *
     * @var value-of<PluginMarketplaceSource> $source
     */
    #[Required(enum: PluginMarketplaceSource::class)]
    public string $source;

    /**
     * Outcome of the plugin marketplace's most recent synchronization: one of `success`, `in_progress`, `failed_content`, `failed_transient`, `failed_auth`, `failed_limits`; a value this API does not yet name is returned as stored. Null until a synchronization is first attempted — so always for a `manual` plugin marketplace.
     *
     * @var value-of<SyncStatus>|null $syncStatus
     */
    #[Required('sync_status', enum: SyncStatus::class)]
    public ?string $syncStatus;

    /**
     * `new PluginMarketplace()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * PluginMarketplace::with(
     *   id: ...,
     *   createdAt: ...,
     *   defaultInstallationPreference: ...,
     *   lastSyncEndedAt: ...,
     *   lastSyncReadSHA: ...,
     *   name: ...,
     *   owner: ...,
     *   source: ...,
     *   syncStatus: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new PluginMarketplace())
     *   ->withID(...)
     *   ->withCreatedAt(...)
     *   ->withDefaultInstallationPreference(...)
     *   ->withLastSyncEndedAt(...)
     *   ->withLastSyncReadSHA(...)
     *   ->withName(...)
     *   ->withOwner(...)
     *   ->withSource(...)
     *   ->withSyncStatus(...)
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
     * @param PluginInstallationPreference|value-of<PluginInstallationPreference>|null $defaultInstallationPreference
     * @param PluginOwnerShape $owner
     * @param PluginMarketplaceSource|value-of<PluginMarketplaceSource> $source
     * @param SyncStatus|value-of<SyncStatus>|null $syncStatus
     */
    public static function with(
        string $id,
        \DateTimeInterface $createdAt,
        PluginInstallationPreference|string|null $defaultInstallationPreference,
        ?\DateTimeInterface $lastSyncEndedAt,
        ?string $lastSyncReadSHA,
        string $name,
        PluginOwnerOrganization|array|PluginOwnerUser $owner,
        PluginMarketplaceSource|string $source,
        SyncStatus|string|null $syncStatus,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['createdAt'] = $createdAt;
        $self['defaultInstallationPreference'] = $defaultInstallationPreference;
        $self['lastSyncEndedAt'] = $lastSyncEndedAt;
        $self['lastSyncReadSHA'] = $lastSyncReadSHA;
        $self['name'] = $name;
        $self['owner'] = $owner;
        $self['source'] = $source;
        $self['syncStatus'] = $syncStatus;

        return $self;
    }

    /**
     * The plugin marketplace's ID, prefixed `marketplace_`.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * RFC 3339.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * Organization plugin marketplace: the organization-wide setting every Plugin in it with no setting of its own gets. Null for a member's personal plugin marketplace. One of `required`, `auto_install`, `available`, `not_available`; a value this API does not yet name is returned as stored.
     *
     * @param PluginInstallationPreference|value-of<PluginInstallationPreference>|null $defaultInstallationPreference
     */
    public function withDefaultInstallationPreference(
        PluginInstallationPreference|string|null $defaultInstallationPreference
    ): self {
        $self = clone $this;
        $self['defaultInstallationPreference'] = $defaultInstallationPreference;

        return $self;
    }

    /**
     * RFC 3339. When the most recent synchronization attempt to finish did so, whatever its outcome; for a repository plugin marketplace no synchronization has run on yet, when it was created. Null for a plugin marketplace that is not synchronized from a repository.
     */
    public function withLastSyncEndedAt(
        ?\DateTimeInterface $lastSyncEndedAt
    ): self {
        $self = clone $this;
        $self['lastSyncEndedAt'] = $lastSyncEndedAt;

        return $self;
    }

    /**
     * The commit the last synchronization attempt that reached the repository read, whether or not its content was then accepted (see `sync_status`); an attempt that ends `failed_auth` or `failed_transient` leaves it unchanged. Null until an attempt has first read the repository, and for a plugin marketplace that is not synchronized from a repository.
     */
    public function withLastSyncReadSHA(?string $lastSyncReadSHA): self
    {
        $self = clone $this;
        $self['lastSyncReadSHA'] = $lastSyncReadSHA;

        return $self;
    }

    /**
     * Fixed for the plugin marketplace's lifetime.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * The organization, or the member whose personal plugin marketplace it is.
     *
     * @param PluginOwnerShape $owner
     */
    public function withOwner(
        PluginOwnerOrganization|array|PluginOwnerUser $owner
    ): self {
        $self = clone $this;
        $self['owner'] = $owner;

        return $self;
    }

    /**
     * Where the plugin marketplace's Plugins come from: `manual` when they are uploaded; `github`, `gitlab` or `public_git` when they are synchronized from the Git repository the owner connected, into which nothing can be uploaded; `directory` is Anthropic's own catalog, which this API does not list. A value this API does not yet name is returned as stored.
     *
     * @param PluginMarketplaceSource|value-of<PluginMarketplaceSource> $source
     */
    public function withSource(PluginMarketplaceSource|string $source): self
    {
        $self = clone $this;
        $self['source'] = $source;

        return $self;
    }

    /**
     * Outcome of the plugin marketplace's most recent synchronization: one of `success`, `in_progress`, `failed_content`, `failed_transient`, `failed_auth`, `failed_limits`; a value this API does not yet name is returned as stored. Null until a synchronization is first attempted — so always for a `manual` plugin marketplace.
     *
     * @param SyncStatus|value-of<SyncStatus>|null $syncStatus
     */
    public function withSyncStatus(SyncStatus|string|null $syncStatus): self
    {
        $self = clone $this;
        $self['syncStatus'] = $syncStatus;

        return $self;
    }

    /**
     * Always `plugin_marketplace`.
     *
     * @param 'plugin_marketplace' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
