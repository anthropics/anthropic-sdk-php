<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Plugins;

use Anthropic\Beta\Organization\Plugins\Plugin\CreatedBy;
use Anthropic\Beta\Organization\Plugins\Plugin\OrganizationInstallationPreference;
use Anthropic\Beta\Organization\Plugins\Plugin\Owner;
use Anthropic\Beta\Organization\Plugins\Plugin\Reach;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-import-type PluginComponentShape from \Anthropic\Beta\Organization\Plugins\PluginComponent
 * @phpstan-import-type PluginContentScanShape from \Anthropic\Beta\Organization\Plugins\PluginContentScan
 * @phpstan-import-type CreatedByShape from \Anthropic\Beta\Organization\Plugins\Plugin\CreatedBy
 * @phpstan-import-type OwnerShape from \Anthropic\Beta\Organization\Plugins\Plugin\Owner
 * @phpstan-import-type CreatedByVariants from \Anthropic\Beta\Organization\Plugins\Plugin\CreatedBy
 * @phpstan-import-type OwnerVariants from \Anthropic\Beta\Organization\Plugins\Plugin\Owner
 *
 * @phpstan-type PluginShape = array{
 *   id: string,
 *   components: list<PluginComponent|PluginComponentShape>|null,
 *   contentScan: null|PluginContentScan|PluginContentScanShape,
 *   createdAt: \DateTimeInterface,
 *   createdBy: CreatedByShape|null,
 *   description: string|null,
 *   displayName: string|null,
 *   latestVersionID: string,
 *   manifestVersion: string|null,
 *   marketplaceID: string,
 *   name: string,
 *   organizationInstallationPreference: null|OrganizationInstallationPreference|value-of<OrganizationInstallationPreference>,
 *   organizationInstallationPreferenceInherited: bool|null,
 *   owner: OwnerShape,
 *   reach: null|Reach|value-of<Reach>,
 *   servedVersionID: string,
 *   servedVersionPinned: bool,
 *   type: 'plugin',
 *   updatedAt: \DateTimeInterface,
 * }
 */
final class Plugin implements BaseModel
{
    /** @use SdkModel<PluginShape> */
    use SdkModel;

    /**
     * Always `plugin`.
     *
     * @var 'plugin' $type
     */
    #[Required(type: new ConstantOf('plugin'))]
    public string $type = 'plugin';

    /**
     * The Plugin's ID.
     */
    #[Required]
    public string $id;

    /**
     * What the served version contains; null when not enumerated.
     *
     * @var list<PluginComponent>|null $components
     */
    #[Required(list: PluginComponent::class)]
    public ?array $components;

    /**
     * The served version's content scan; null when it has not been scanned.
     */
    #[Required('content_scan')]
    public ?PluginContentScan $contentScan;

    /**
     * RFC 3339.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * Who created the Plugin; null when no creator is recorded.
     *
     * @var CreatedByVariants|null $createdBy
     */
    #[Required('created_by', union: CreatedBy::class)]
    public PluginUserActor|PluginAPIActor|null $createdBy;

    /**
     * The served version's description.
     */
    #[Required]
    public ?string $description;

    /**
     * The served version's display name.
     */
    #[Required('display_name')]
    public ?string $displayName;

    /**
     * The newest version.
     */
    #[Required('latest_version_id')]
    public string $latestVersionID;

    /**
     * The served version's manifest `version`, normalized for display, or `null` (the Plugin Version's `manifest_version` says how and when).
     */
    #[Required('manifest_version')]
    public ?string $manifestVersion;

    /**
     * The ID of the plugin marketplace the Plugin lives in.
     */
    #[Required('marketplace_id')]
    public string $marketplaceID;

    /**
     * Lowercase identifier, unique within its plugin marketplace. Fixed for an organization-owned Plugin's lifetime; a member-owned Plugin's changes when its owner renames it in claude.ai, while its `id` stays the same.
     */
    #[Required]
    public string $name;

    /**
     * Organization-owned Plugin: the organization-wide installation setting every member gets unless an RBAC Group they belong to holds its own — the Plugin's own setting, or its plugin marketplace's default. Null for a member-owned Plugin, which has shares instead. One of `required`, `auto_install`, `available`, `not_available`; a value this API does not yet name is returned as stored.
     *
     * @var value-of<OrganizationInstallationPreference>|null $organizationInstallationPreference
     */
    #[Required(
        'organization_installation_preference',
        enum: OrganizationInstallationPreference::class,
    )]
    public ?string $organizationInstallationPreference;

    /**
     * Organization-owned Plugin: true while it has no organization-wide setting of its own and `organization_installation_preference` is its plugin marketplace's default. Null for a member-owned Plugin.
     */
    #[Required('organization_installation_preference_inherited')]
    public ?bool $organizationInstallationPreferenceInherited;

    /**
     * Who owns the Plugin: the organization, or the member whose personal plugin marketplace it lives in.
     *
     * @var OwnerVariants $owner
     */
    #[Required(union: Owner::class)]
    public PluginOwnerOrganization|PluginOwnerUser $owner;

    /**
     * How far the served version reaches, or `null` if it is not classified.
     *
     * `remote` means it declares an MCP server or a CLI, or something that counts as one. `privileged` means it is not `remote`, but declares a hook (of any type, even one that posts to a URL), monitor, language server, Claude Code workflow (any file in a `workflows/` folder at its root counts as one), or settings, or has a skill, command, or other Markdown file whose frontmatter pre-approves tools (`allowed-tools` with any value other than an empty one or one that names only `AskUserQuestion`, `TodoWrite`, and `ToolSearch`). It is also `privileged` if it is not `remote` and the text of any of its skills or commands contains a shell command marked with `!`, because Claude Code can run such a command when it loads that text. The same is true of text that could become such a command when an argument or a plugin option is filled in. Text in other Markdown files can count too, for example in any file named `SKILL.md`, or in every Markdown file if the server cannot tell which ones Claude Code would load. Otherwise it is `contained`.
     *
     * If the frontmatter or text of a skill, command, or other Markdown file that could change the value could not be read, or was past a size limit, the version is `null` or `privileged` (or `remote`, if something else it declares makes it `remote`), not `contained`. The value is normally worked out when a version is stored, under the rules of that time, so an older version can be `null`, `contained` where the same files stored today would be `privileged`, `remote`, or `null`, or `privileged` where they would be `contained` or `remote`.
     *
     * @var value-of<Reach>|null $reach
     */
    #[Required(enum: Reach::class)]
    public ?string $reach;

    /**
     * The version claude.ai serves to members.
     */
    #[Required('served_version_id')]
    public string $servedVersionID;

    /**
     * True once the served version has been pinned, through Update Plugin or in claude.ai. While false, a new version normally becomes the served version when it is stored. While the newest version is not the served version, as when a version saved in claude.ai is waiting for its content scan, `served_version_id` differs from `latest_version_id`.
     */
    #[Required('served_version_pinned')]
    public bool $servedVersionPinned;

    /**
     * RFC 3339. Moves on a served-version change (including pinning an unpinned Plugin to the version it already serves) and, normally, on a new version. A version saved in claude.ai that waits for its content scan moves it when it becomes the served version, and not necessarily when it is stored. A change to the Plugin's installation settings or shares does not move it.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * `new Plugin()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * Plugin::with(
     *   id: ...,
     *   components: ...,
     *   contentScan: ...,
     *   createdAt: ...,
     *   createdBy: ...,
     *   description: ...,
     *   displayName: ...,
     *   latestVersionID: ...,
     *   manifestVersion: ...,
     *   marketplaceID: ...,
     *   name: ...,
     *   organizationInstallationPreference: ...,
     *   organizationInstallationPreferenceInherited: ...,
     *   owner: ...,
     *   reach: ...,
     *   servedVersionID: ...,
     *   servedVersionPinned: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new Plugin())
     *   ->withID(...)
     *   ->withComponents(...)
     *   ->withContentScan(...)
     *   ->withCreatedAt(...)
     *   ->withCreatedBy(...)
     *   ->withDescription(...)
     *   ->withDisplayName(...)
     *   ->withLatestVersionID(...)
     *   ->withManifestVersion(...)
     *   ->withMarketplaceID(...)
     *   ->withName(...)
     *   ->withOrganizationInstallationPreference(...)
     *   ->withOrganizationInstallationPreferenceInherited(...)
     *   ->withOwner(...)
     *   ->withReach(...)
     *   ->withServedVersionID(...)
     *   ->withServedVersionPinned(...)
     *   ->withUpdatedAt(...)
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
     * @param list<PluginComponent|PluginComponentShape>|null $components
     * @param PluginContentScan|PluginContentScanShape|null $contentScan
     * @param CreatedByShape|null $createdBy
     * @param OrganizationInstallationPreference|value-of<OrganizationInstallationPreference>|null $organizationInstallationPreference
     * @param OwnerShape $owner
     * @param Reach|value-of<Reach>|null $reach
     */
    public static function with(
        string $id,
        ?array $components,
        PluginContentScan|array|null $contentScan,
        \DateTimeInterface $createdAt,
        PluginUserActor|array|PluginAPIActor|null $createdBy,
        ?string $description,
        ?string $displayName,
        string $latestVersionID,
        ?string $manifestVersion,
        string $marketplaceID,
        string $name,
        OrganizationInstallationPreference|string|null $organizationInstallationPreference,
        ?bool $organizationInstallationPreferenceInherited,
        PluginOwnerOrganization|array|PluginOwnerUser $owner,
        Reach|string|null $reach,
        string $servedVersionID,
        bool $servedVersionPinned,
        \DateTimeInterface $updatedAt,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['components'] = $components;
        $self['contentScan'] = $contentScan;
        $self['createdAt'] = $createdAt;
        $self['createdBy'] = $createdBy;
        $self['description'] = $description;
        $self['displayName'] = $displayName;
        $self['latestVersionID'] = $latestVersionID;
        $self['manifestVersion'] = $manifestVersion;
        $self['marketplaceID'] = $marketplaceID;
        $self['name'] = $name;
        $self['organizationInstallationPreference'] = $organizationInstallationPreference;
        $self['organizationInstallationPreferenceInherited'] = $organizationInstallationPreferenceInherited;
        $self['owner'] = $owner;
        $self['reach'] = $reach;
        $self['servedVersionID'] = $servedVersionID;
        $self['servedVersionPinned'] = $servedVersionPinned;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * The Plugin's ID.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * What the served version contains; null when not enumerated.
     *
     * @param list<PluginComponent|PluginComponentShape>|null $components
     */
    public function withComponents(?array $components): self
    {
        $self = clone $this;
        $self['components'] = $components;

        return $self;
    }

    /**
     * The served version's content scan; null when it has not been scanned.
     *
     * @param PluginContentScan|PluginContentScanShape|null $contentScan
     */
    public function withContentScan(
        PluginContentScan|array|null $contentScan
    ): self {
        $self = clone $this;
        $self['contentScan'] = $contentScan;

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
     * Who created the Plugin; null when no creator is recorded.
     *
     * @param CreatedByShape|null $createdBy
     */
    public function withCreatedBy(
        PluginUserActor|array|PluginAPIActor|null $createdBy
    ): self {
        $self = clone $this;
        $self['createdBy'] = $createdBy;

        return $self;
    }

    /**
     * The served version's description.
     */
    public function withDescription(?string $description): self
    {
        $self = clone $this;
        $self['description'] = $description;

        return $self;
    }

    /**
     * The served version's display name.
     */
    public function withDisplayName(?string $displayName): self
    {
        $self = clone $this;
        $self['displayName'] = $displayName;

        return $self;
    }

    /**
     * The newest version.
     */
    public function withLatestVersionID(string $latestVersionID): self
    {
        $self = clone $this;
        $self['latestVersionID'] = $latestVersionID;

        return $self;
    }

    /**
     * The served version's manifest `version`, normalized for display, or `null` (the Plugin Version's `manifest_version` says how and when).
     */
    public function withManifestVersion(?string $manifestVersion): self
    {
        $self = clone $this;
        $self['manifestVersion'] = $manifestVersion;

        return $self;
    }

    /**
     * The ID of the plugin marketplace the Plugin lives in.
     */
    public function withMarketplaceID(string $marketplaceID): self
    {
        $self = clone $this;
        $self['marketplaceID'] = $marketplaceID;

        return $self;
    }

    /**
     * Lowercase identifier, unique within its plugin marketplace. Fixed for an organization-owned Plugin's lifetime; a member-owned Plugin's changes when its owner renames it in claude.ai, while its `id` stays the same.
     */
    public function withName(string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Organization-owned Plugin: the organization-wide installation setting every member gets unless an RBAC Group they belong to holds its own — the Plugin's own setting, or its plugin marketplace's default. Null for a member-owned Plugin, which has shares instead. One of `required`, `auto_install`, `available`, `not_available`; a value this API does not yet name is returned as stored.
     *
     * @param OrganizationInstallationPreference|value-of<OrganizationInstallationPreference>|null $organizationInstallationPreference
     */
    public function withOrganizationInstallationPreference(
        OrganizationInstallationPreference|string|null $organizationInstallationPreference,
    ): self {
        $self = clone $this;
        $self['organizationInstallationPreference'] = $organizationInstallationPreference;

        return $self;
    }

    /**
     * Organization-owned Plugin: true while it has no organization-wide setting of its own and `organization_installation_preference` is its plugin marketplace's default. Null for a member-owned Plugin.
     */
    public function withOrganizationInstallationPreferenceInherited(
        ?bool $organizationInstallationPreferenceInherited
    ): self {
        $self = clone $this;
        $self['organizationInstallationPreferenceInherited'] = $organizationInstallationPreferenceInherited;

        return $self;
    }

    /**
     * Who owns the Plugin: the organization, or the member whose personal plugin marketplace it lives in.
     *
     * @param OwnerShape $owner
     */
    public function withOwner(
        PluginOwnerOrganization|array|PluginOwnerUser $owner
    ): self {
        $self = clone $this;
        $self['owner'] = $owner;

        return $self;
    }

    /**
     * How far the served version reaches, or `null` if it is not classified.
     *
     * `remote` means it declares an MCP server or a CLI, or something that counts as one. `privileged` means it is not `remote`, but declares a hook (of any type, even one that posts to a URL), monitor, language server, Claude Code workflow (any file in a `workflows/` folder at its root counts as one), or settings, or has a skill, command, or other Markdown file whose frontmatter pre-approves tools (`allowed-tools` with any value other than an empty one or one that names only `AskUserQuestion`, `TodoWrite`, and `ToolSearch`). It is also `privileged` if it is not `remote` and the text of any of its skills or commands contains a shell command marked with `!`, because Claude Code can run such a command when it loads that text. The same is true of text that could become such a command when an argument or a plugin option is filled in. Text in other Markdown files can count too, for example in any file named `SKILL.md`, or in every Markdown file if the server cannot tell which ones Claude Code would load. Otherwise it is `contained`.
     *
     * If the frontmatter or text of a skill, command, or other Markdown file that could change the value could not be read, or was past a size limit, the version is `null` or `privileged` (or `remote`, if something else it declares makes it `remote`), not `contained`. The value is normally worked out when a version is stored, under the rules of that time, so an older version can be `null`, `contained` where the same files stored today would be `privileged`, `remote`, or `null`, or `privileged` where they would be `contained` or `remote`.
     *
     * @param Reach|value-of<Reach>|null $reach
     */
    public function withReach(Reach|string|null $reach): self
    {
        $self = clone $this;
        $self['reach'] = $reach;

        return $self;
    }

    /**
     * The version claude.ai serves to members.
     */
    public function withServedVersionID(string $servedVersionID): self
    {
        $self = clone $this;
        $self['servedVersionID'] = $servedVersionID;

        return $self;
    }

    /**
     * True once the served version has been pinned, through Update Plugin or in claude.ai. While false, a new version normally becomes the served version when it is stored. While the newest version is not the served version, as when a version saved in claude.ai is waiting for its content scan, `served_version_id` differs from `latest_version_id`.
     */
    public function withServedVersionPinned(bool $servedVersionPinned): self
    {
        $self = clone $this;
        $self['servedVersionPinned'] = $servedVersionPinned;

        return $self;
    }

    /**
     * Always `plugin`.
     *
     * @param 'plugin' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * RFC 3339. Moves on a served-version change (including pinning an unpinned Plugin to the version it already serves) and, normally, on a new version. A version saved in claude.ai that waits for its content scan moves it when it becomes the served version, and not necessarily when it is stored. A change to the Plugin's installation settings or shares does not move it.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
