<?php

declare(strict_types=1);

namespace Anthropic\Beta\Agents;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Resolved default configuration for all skills from an MCP server.
 *
 * @phpstan-import-type BetaManagedAgentsMCPSkillPermissionPolicyShape from \Anthropic\Beta\Agents\BetaManagedAgentsMCPSkillPermissionPolicy
 * @phpstan-import-type BetaManagedAgentsMCPSkillPermissionPolicyVariants from \Anthropic\Beta\Agents\BetaManagedAgentsMCPSkillPermissionPolicy
 *
 * @phpstan-type BetaManagedAgentsMCPSkillsDefaultConfigShape = array{
 *   permissionPolicy: BetaManagedAgentsMCPSkillPermissionPolicyShape
 * }
 */
final class BetaManagedAgentsMCPSkillsDefaultConfig implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsMCPSkillsDefaultConfigShape> */
    use SdkModel;

    /**
     * Permission policy for reading a skill.
     *
     * @var BetaManagedAgentsMCPSkillPermissionPolicyVariants $permissionPolicy
     */
    #[Required(
        'permission_policy',
        union: BetaManagedAgentsMCPSkillPermissionPolicy::class,
    )]
    public BetaManagedAgentsAlwaysAllowPolicy|BetaManagedAgentsAskOncePolicy|BetaManagedAgentsAutoPolicy $permissionPolicy;

    /**
     * `new BetaManagedAgentsMCPSkillsDefaultConfig()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaManagedAgentsMCPSkillsDefaultConfig::with(permissionPolicy: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaManagedAgentsMCPSkillsDefaultConfig())->withPermissionPolicy(...)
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
     * @param BetaManagedAgentsMCPSkillPermissionPolicyShape $permissionPolicy
     */
    public static function with(
        BetaManagedAgentsAlwaysAllowPolicy|array|BetaManagedAgentsAskOncePolicy|BetaManagedAgentsAutoPolicy $permissionPolicy,
    ): self {
        $self = new self;

        $self['permissionPolicy'] = $permissionPolicy;

        return $self;
    }

    /**
     * Permission policy for reading a skill.
     *
     * @param BetaManagedAgentsMCPSkillPermissionPolicyShape $permissionPolicy
     */
    public function withPermissionPolicy(
        BetaManagedAgentsAlwaysAllowPolicy|array|BetaManagedAgentsAskOncePolicy|BetaManagedAgentsAutoPolicy $permissionPolicy,
    ): self {
        $self = clone $this;
        $self['permissionPolicy'] = $permissionPolicy;

        return $self;
    }
}
