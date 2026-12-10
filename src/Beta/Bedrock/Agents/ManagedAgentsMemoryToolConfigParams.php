<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Beta\Agents\BetaManagedAgentsAlwaysAllowPolicy;
use Anthropic\Beta\Agents\BetaManagedAgentsAlwaysAskPolicy;
use Anthropic\Beta\Agents\BetaManagedAgentsAutoPolicy;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsMemoryToolConfigParams\PermissionPolicy;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Configuration override for a specific memory tool.
 *
 * @phpstan-import-type PermissionPolicyShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsMemoryToolConfigParams\PermissionPolicy
 * @phpstan-import-type PermissionPolicyVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsMemoryToolConfigParams\PermissionPolicy
 *
 * @phpstan-type ManagedAgentsMemoryToolConfigParamsShape = array{
 *   name: ManagedAgentsMemoryToolName|value-of<ManagedAgentsMemoryToolName>,
 *   enabled?: bool|null,
 *   permissionPolicy?: PermissionPolicyShape|null,
 *   type?: null|ManagedAgentsMemoryToolName|value-of<ManagedAgentsMemoryToolName>,
 * }
 */
final class ManagedAgentsMemoryToolConfigParams implements BaseModel
{
    /** @use SdkModel<ManagedAgentsMemoryToolConfigParamsShape> */
    use SdkModel;

    /**
     * The memory tool this entry configures. At most one entry per tool.
     *
     * @var value-of<ManagedAgentsMemoryToolName> $name
     */
    #[Required(enum: ManagedAgentsMemoryToolName::class)]
    public string $name;

    /**
     * Whether this tool is enabled and available to Claude. Overrides the default_config setting.
     */
    #[Optional(nullable: true)]
    public ?bool $enabled;

    /**
     * Permission policy for this tool. Overrides the default_config setting.
     *
     * @var PermissionPolicyVariants|null $permissionPolicy
     */
    #[Optional(
        'permission_policy',
        union: PermissionPolicy::class,
        nullable: true,
    )]
    public BetaManagedAgentsAlwaysAllowPolicy|BetaManagedAgentsAlwaysAskPolicy|BetaManagedAgentsAutoPolicy|null $permissionPolicy;

    /**
     * Optional. Must equal `name`.
     *
     * @var value-of<ManagedAgentsMemoryToolName>|null $type
     */
    #[Optional(enum: ManagedAgentsMemoryToolName::class)]
    public ?string $type;

    /**
     * `new ManagedAgentsMemoryToolConfigParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsMemoryToolConfigParams::with(name: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsMemoryToolConfigParams())->withName(...)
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
     * @param ManagedAgentsMemoryToolName|value-of<ManagedAgentsMemoryToolName> $name
     * @param PermissionPolicyShape|null $permissionPolicy
     * @param ManagedAgentsMemoryToolName|value-of<ManagedAgentsMemoryToolName>|null $type
     */
    public static function with(
        ManagedAgentsMemoryToolName|string $name,
        ?bool $enabled = null,
        BetaManagedAgentsAlwaysAllowPolicy|array|BetaManagedAgentsAlwaysAskPolicy|BetaManagedAgentsAutoPolicy|null $permissionPolicy = null,
        ManagedAgentsMemoryToolName|string|null $type = null,
    ): self {
        $self = new self;

        $self['name'] = $name;

        null !== $enabled && $self['enabled'] = $enabled;
        null !== $permissionPolicy && $self['permissionPolicy'] = $permissionPolicy;
        null !== $type && $self['type'] = $type;

        return $self;
    }

    /**
     * The memory tool this entry configures. At most one entry per tool.
     *
     * @param ManagedAgentsMemoryToolName|value-of<ManagedAgentsMemoryToolName> $name
     */
    public function withName(ManagedAgentsMemoryToolName|string $name): self
    {
        $self = clone $this;
        $self['name'] = $name;

        return $self;
    }

    /**
     * Whether this tool is enabled and available to Claude. Overrides the default_config setting.
     */
    public function withEnabled(?bool $enabled): self
    {
        $self = clone $this;
        $self['enabled'] = $enabled;

        return $self;
    }

    /**
     * Permission policy for this tool. Overrides the default_config setting.
     *
     * @param PermissionPolicyShape|null $permissionPolicy
     */
    public function withPermissionPolicy(
        BetaManagedAgentsAlwaysAllowPolicy|array|BetaManagedAgentsAlwaysAskPolicy|BetaManagedAgentsAutoPolicy|null $permissionPolicy,
    ): self {
        $self = clone $this;
        $self['permissionPolicy'] = $permissionPolicy;

        return $self;
    }

    /**
     * Optional. Must equal `name`.
     *
     * @param ManagedAgentsMemoryToolName|value-of<ManagedAgentsMemoryToolName> $type
     */
    public function withType(ManagedAgentsMemoryToolName|string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
