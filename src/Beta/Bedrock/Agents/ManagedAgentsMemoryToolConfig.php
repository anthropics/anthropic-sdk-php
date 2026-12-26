<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Beta\Agents\BetaManagedAgentsAlwaysAllowPolicy;
use Anthropic\Beta\Agents\BetaManagedAgentsAlwaysAskPolicy;
use Anthropic\Beta\Agents\BetaManagedAgentsAutoPolicy;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsMemoryToolConfig\PermissionPolicy;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Configuration for a specific memory tool, with every default filled in.
 *
 * @phpstan-import-type PermissionPolicyShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsMemoryToolConfig\PermissionPolicy
 * @phpstan-import-type PermissionPolicyVariants from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsMemoryToolConfig\PermissionPolicy
 *
 * @phpstan-type ManagedAgentsMemoryToolConfigShape = array{
 *   enabled: bool,
 *   name: ManagedAgentsMemoryToolName|value-of<ManagedAgentsMemoryToolName>,
 *   permissionPolicy: PermissionPolicyShape,
 *   type: ManagedAgentsMemoryToolName|value-of<ManagedAgentsMemoryToolName>,
 * }
 */
final class ManagedAgentsMemoryToolConfig implements BaseModel
{
    /** @use SdkModel<ManagedAgentsMemoryToolConfigShape> */
    use SdkModel;

    #[Required]
    public bool $enabled;

    /**
     * Memory tool identifier. `memory_list`, `memory_read` and `memory_search` read. `memory_write`, `memory_str_replace`, `memory_append` and `memory_delete` write.
     *
     * @var value-of<ManagedAgentsMemoryToolName> $name
     */
    #[Required(enum: ManagedAgentsMemoryToolName::class)]
    public string $name;

    /**
     * Permission policy for tool execution.
     *
     * @var PermissionPolicyVariants $permissionPolicy
     */
    #[Required('permission_policy', union: PermissionPolicy::class)]
    public BetaManagedAgentsAlwaysAllowPolicy|BetaManagedAgentsAlwaysAskPolicy|BetaManagedAgentsAutoPolicy $permissionPolicy;

    /**
     * The same value as `name`.
     *
     * @var value-of<ManagedAgentsMemoryToolName> $type
     */
    #[Required(enum: ManagedAgentsMemoryToolName::class)]
    public string $type;

    /**
     * `new ManagedAgentsMemoryToolConfig()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsMemoryToolConfig::with(
     *   enabled: ...,
     *   name: ...,
     *   permissionPolicy: ...,
     *   type: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsMemoryToolConfig())
     *   ->withEnabled(...)
     *   ->withName(...)
     *   ->withPermissionPolicy(...)
     *   ->withType(...)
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
     * @param PermissionPolicyShape $permissionPolicy
     * @param ManagedAgentsMemoryToolName|value-of<ManagedAgentsMemoryToolName> $type
     */
    public static function with(
        bool $enabled,
        ManagedAgentsMemoryToolName|string $name,
        BetaManagedAgentsAlwaysAllowPolicy|array|BetaManagedAgentsAlwaysAskPolicy|BetaManagedAgentsAutoPolicy $permissionPolicy,
        ManagedAgentsMemoryToolName|string $type,
    ): self {
        $self = new self;

        $self['enabled'] = $enabled;
        $self['name'] = $name;
        $self['permissionPolicy'] = $permissionPolicy;
        $self['type'] = $type;

        return $self;
    }

    public function withEnabled(bool $enabled): self
    {
        $self = clone $this;
        $self['enabled'] = $enabled;

        return $self;
    }

    /**
     * Memory tool identifier. `memory_list`, `memory_read` and `memory_search` read. `memory_write`, `memory_str_replace`, `memory_append` and `memory_delete` write.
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
     * Permission policy for tool execution.
     *
     * @param PermissionPolicyShape $permissionPolicy
     */
    public function withPermissionPolicy(
        BetaManagedAgentsAlwaysAllowPolicy|array|BetaManagedAgentsAlwaysAskPolicy|BetaManagedAgentsAutoPolicy $permissionPolicy,
    ): self {
        $self = clone $this;
        $self['permissionPolicy'] = $permissionPolicy;

        return $self;
    }

    /**
     * The same value as `name`.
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
