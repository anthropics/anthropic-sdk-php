<?php

declare(strict_types=1);

namespace Anthropic\Beta\Agents;

use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Default configuration for all skills from an MCP server.
 *
 * @phpstan-import-type BetaManagedAgentsMCPSkillPermissionPolicyShape from \Anthropic\Beta\Agents\BetaManagedAgentsMCPSkillPermissionPolicy
 * @phpstan-import-type BetaManagedAgentsMCPSkillPermissionPolicyVariants from \Anthropic\Beta\Agents\BetaManagedAgentsMCPSkillPermissionPolicy
 *
 * @phpstan-type BetaManagedAgentsMCPSkillsDefaultConfigParamsShape = array{
 *   permissionPolicy?: BetaManagedAgentsMCPSkillPermissionPolicyShape|null
 * }
 */
final class BetaManagedAgentsMCPSkillsDefaultConfigParams implements BaseModel
{
    /** @use SdkModel<BetaManagedAgentsMCPSkillsDefaultConfigParamsShape> */
    use SdkModel;

    /**
     * Permission policy for reading a skill. Defaults to `ask_once`.
     *
     * @var BetaManagedAgentsMCPSkillPermissionPolicyVariants|null $permissionPolicy
     */
    #[Optional(
        'permission_policy',
        union: BetaManagedAgentsMCPSkillPermissionPolicy::class,
        nullable: true,
    )]
    public BetaManagedAgentsAlwaysAllowPolicy|BetaManagedAgentsAskOncePolicy|BetaManagedAgentsAutoPolicy|null $permissionPolicy;

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param BetaManagedAgentsMCPSkillPermissionPolicyShape|null $permissionPolicy
     */
    public static function with(
        BetaManagedAgentsAlwaysAllowPolicy|array|BetaManagedAgentsAskOncePolicy|BetaManagedAgentsAutoPolicy|null $permissionPolicy = null,
    ): self {
        $self = new self;

        null !== $permissionPolicy && $self['permissionPolicy'] = $permissionPolicy;

        return $self;
    }

    /**
     * Permission policy for reading a skill. Defaults to `ask_once`.
     *
     * @param BetaManagedAgentsMCPSkillPermissionPolicyShape|null $permissionPolicy
     */
    public function withPermissionPolicy(
        BetaManagedAgentsAlwaysAllowPolicy|array|BetaManagedAgentsAskOncePolicy|BetaManagedAgentsAutoPolicy|null $permissionPolicy,
    ): self {
        $self = clone $this;
        $self['permissionPolicy'] = $permissionPolicy;

        return $self;
    }
}
