<?php

declare(strict_types=1);

namespace Anthropic\Organization\Plugins\Shares;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;
use Anthropic\Organization\Plugins\PluginShareTarget;
use Anthropic\Organization\Plugins\PluginTargetOrganization;
use Anthropic\Organization\Plugins\PluginTargetOrganizationMember;
use Anthropic\Organization\Plugins\PluginTargetRBACGroup;

/**
 * One share the owner of a member-owned Plugin has given. Shares are
 * read-only in this API and have no ID of their own. The Plugin's `owner` is
 * the member who gave the share.
 *
 * @phpstan-import-type PluginShareTargetShape from \Anthropic\Organization\Plugins\PluginShareTarget
 * @phpstan-import-type PluginShareTargetVariants from \Anthropic\Organization\Plugins\PluginShareTarget
 *
 * @phpstan-type PluginShareShape = array{
 *   grantedAt: \DateTimeInterface,
 *   pluginID: string,
 *   target: PluginShareTargetShape,
 *   type: 'plugin_share',
 * }
 */
final class PluginShare implements BaseModel
{
    /** @use SdkModel<PluginShareShape> */
    use SdkModel;

    /**
     * Always `plugin_share`.
     *
     * @var 'plugin_share' $type
     */
    #[Required(type: new ConstantOf('plugin_share'))]
    public string $type = 'plugin_share';

    /**
     * When the share was given; a share whose role is later changed in claude.ai is re-granted and carries the time of that change.
     */
    #[Required('granted_at')]
    public \DateTimeInterface $grantedAt;

    /**
     * The Plugin's ID.
     */
    #[Required('plugin_id')]
    public string $pluginID;

    /**
     * Who the Plugin is shared with: `organization` (every member), `rbac_group` (one RBAC Group), or `organization_member` (one member).
     *
     * @var PluginShareTargetVariants $target
     */
    #[Required(union: PluginShareTarget::class)]
    public PluginTargetOrganization|PluginTargetRBACGroup|PluginTargetOrganizationMember $target;

    /**
     * `new PluginShare()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * PluginShare::with(grantedAt: ..., pluginID: ..., target: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new PluginShare())->withGrantedAt(...)->withPluginID(...)->withTarget(...)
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
     * @param PluginShareTargetShape $target
     */
    public static function with(
        \DateTimeInterface $grantedAt,
        string $pluginID,
        PluginTargetOrganization|array|PluginTargetRBACGroup|PluginTargetOrganizationMember $target,
    ): self {
        $self = new self;

        $self['grantedAt'] = $grantedAt;
        $self['pluginID'] = $pluginID;
        $self['target'] = $target;

        return $self;
    }

    /**
     * When the share was given; a share whose role is later changed in claude.ai is re-granted and carries the time of that change.
     */
    public function withGrantedAt(\DateTimeInterface $grantedAt): self
    {
        $self = clone $this;
        $self['grantedAt'] = $grantedAt;

        return $self;
    }

    /**
     * The Plugin's ID.
     */
    public function withPluginID(string $pluginID): self
    {
        $self = clone $this;
        $self['pluginID'] = $pluginID;

        return $self;
    }

    /**
     * Who the Plugin is shared with: `organization` (every member), `rbac_group` (one RBAC Group), or `organization_member` (one member).
     *
     * @param PluginShareTargetShape $target
     */
    public function withTarget(
        PluginTargetOrganization|array|PluginTargetRBACGroup|PluginTargetOrganizationMember $target,
    ): self {
        $self = clone $this;
        $self['target'] = $target;

        return $self;
    }

    /**
     * Always `plugin_share`.
     *
     * @param 'plugin_share' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
