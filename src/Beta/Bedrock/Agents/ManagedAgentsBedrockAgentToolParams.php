<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Beta\Agents\BetaManagedAgentsAgentToolset20260401Params;
use Anthropic\Beta\Agents\BetaManagedAgentsAgentToolsetDefaultConfigParams;
use Anthropic\Beta\Agents\BetaManagedAgentsAlwaysAllowPolicy;
use Anthropic\Beta\Agents\BetaManagedAgentsAlwaysAskPolicy;
use Anthropic\Beta\Agents\BetaManagedAgentsAutoPolicy;
use Anthropic\Beta\Agents\BetaManagedAgentsCustomToolInputSchema;
use Anthropic\Beta\Agents\BetaManagedAgentsCustomToolParams;
use Anthropic\Beta\Agents\BetaManagedAgentsMCPToolConfigParams;
use Anthropic\Beta\Agents\BetaManagedAgentsMCPToolsetDefaultConfigParams;
use Anthropic\Beta\Agents\BetaManagedAgentsMCPToolsetParams;
use Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockAgentToolParams\Type;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * Union type for tool configurations in the tools array of an agent on Amazon Bedrock.
 *
 * Amazon Bedrock does not support the `web_fetch` and `web_search` tools, so `agent_toolset_20260401` holds only `bash`, `read`, `write`, `edit`, `glob` and `grep`. A request fails with a 400 error if a `configs` entry of an `agent_toolset_20260401` tool names `web_fetch` or `web_search`, even with `enabled: false`.
 *
 * @phpstan-import-type BetaManagedAgentsAgentToolset20260401ParamsShape from \Anthropic\Beta\Agents\BetaManagedAgentsAgentToolset20260401Params
 * @phpstan-import-type BetaManagedAgentsMCPToolsetParamsShape from \Anthropic\Beta\Agents\BetaManagedAgentsMCPToolsetParams
 * @phpstan-import-type BetaManagedAgentsCustomToolParamsShape from \Anthropic\Beta\Agents\BetaManagedAgentsCustomToolParams
 * @phpstan-import-type ManagedAgentsMemoryToolset20261030ParamsShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsMemoryToolset20261030Params
 * @phpstan-import-type BetaManagedAgentsAgentToolConfigParamsShape from \Anthropic\Beta\Agents\BetaManagedAgentsAgentToolConfigParams
 * @phpstan-import-type BetaManagedAgentsMCPToolConfigParamsShape from \Anthropic\Beta\Agents\BetaManagedAgentsMCPToolConfigParams
 * @phpstan-import-type ManagedAgentsMemoryToolConfigParamsShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsMemoryToolConfigParams
 * @phpstan-import-type BetaManagedAgentsAgentToolsetDefaultConfigParamsShape from \Anthropic\Beta\Agents\BetaManagedAgentsAgentToolsetDefaultConfigParams
 * @phpstan-import-type BetaManagedAgentsMCPToolsetDefaultConfigParamsShape from \Anthropic\Beta\Agents\BetaManagedAgentsMCPToolsetDefaultConfigParams
 * @phpstan-import-type BetaManagedAgentsCustomToolInputSchemaShape from \Anthropic\Beta\Agents\BetaManagedAgentsCustomToolInputSchema
 * @phpstan-import-type PermissionPolicyShape from \Anthropic\Beta\Agents\BetaManagedAgentsCustomToolParams\PermissionPolicy
 *
 * @phpstan-type ManagedAgentsBedrockAgentToolParamsVariants = BetaManagedAgentsAgentToolset20260401Params|BetaManagedAgentsMCPToolsetParams|BetaManagedAgentsCustomToolParams|ManagedAgentsMemoryToolset20261030Params
 * @phpstan-type ManagedAgentsBedrockAgentToolParamsShape = ManagedAgentsBedrockAgentToolParamsVariants|BetaManagedAgentsAgentToolset20260401ParamsShape|BetaManagedAgentsMCPToolsetParamsShape|BetaManagedAgentsCustomToolParamsShape|ManagedAgentsMemoryToolset20261030ParamsShape
 */
final class ManagedAgentsBedrockAgentToolParams implements ConverterSource
{
    use SdkUnion;

    public static function discriminator(): string
    {
        return 'type';
    }

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [
            'agent_toolset_20260401' => BetaManagedAgentsAgentToolset20260401Params::class,
            'mcp_toolset' => BetaManagedAgentsMCPToolsetParams::class,
            'custom' => BetaManagedAgentsCustomToolParams::class,
            'memory_toolset_20261030' => ManagedAgentsMemoryToolset20261030Params::class,
        ];
    }

    /**
     * Constructs the variant whose `type` matches the given value, forwarding the remaining arguments to its own `with()`.
     *
     * @param ($type is Type::AGENT_TOOLSET_20260401|'agent_toolset_20260401' ? list<BetaManagedAgentsAgentToolConfigParamsShape>|null : ($type is Type::MCP_TOOLSET|'mcp_toolset' ? list<BetaManagedAgentsMCPToolConfigParams|BetaManagedAgentsMCPToolConfigParamsShape>|null : list<ManagedAgentsMemoryToolConfigParams|ManagedAgentsMemoryToolConfigParamsShape>|null)) $configs
     * @param ($type is Type::AGENT_TOOLSET_20260401|'agent_toolset_20260401'|Type::MEMORY_TOOLSET_20261030|'memory_toolset_20261030' ? BetaManagedAgentsAgentToolsetDefaultConfigParams|BetaManagedAgentsAgentToolsetDefaultConfigParamsShape|null : BetaManagedAgentsMCPToolsetDefaultConfigParams|BetaManagedAgentsMCPToolsetDefaultConfigParamsShape|null) $defaultConfig
     * @param BetaManagedAgentsCustomToolInputSchema|BetaManagedAgentsCustomToolInputSchemaShape|null $inputSchema
     * @param PermissionPolicyShape|null $permissionPolicy
     *
     * @return ($type is Type::AGENT_TOOLSET_20260401|'agent_toolset_20260401' ? BetaManagedAgentsAgentToolset20260401Params : ($type is Type::MCP_TOOLSET|'mcp_toolset' ? BetaManagedAgentsMCPToolsetParams : ($type is Type::CUSTOM|'custom' ? BetaManagedAgentsCustomToolParams : ($type is Type::MEMORY_TOOLSET_20261030|'memory_toolset_20261030' ? ManagedAgentsMemoryToolset20261030Params : BetaManagedAgentsAgentToolset20260401Params|BetaManagedAgentsMCPToolsetParams|BetaManagedAgentsCustomToolParams|ManagedAgentsMemoryToolset20261030Params))))
     *
     * @throws \UnhandledMatchError
     */
    public static function with(
        Type|string $type,
        ?array $configs = null,
        BetaManagedAgentsAgentToolsetDefaultConfigParams|array|BetaManagedAgentsMCPToolsetDefaultConfigParams|null $defaultConfig = null,
        ?string $mcpServerName = null,
        ?string $description = null,
        BetaManagedAgentsCustomToolInputSchema|array|null $inputSchema = null,
        ?string $name = null,
        BetaManagedAgentsAlwaysAllowPolicy|array|BetaManagedAgentsAlwaysAskPolicy|BetaManagedAgentsAutoPolicy|null $permissionPolicy = null,
    ): BetaManagedAgentsAgentToolset20260401Params|BetaManagedAgentsMCPToolsetParams|BetaManagedAgentsCustomToolParams|ManagedAgentsMemoryToolset20261030Params {
        return match ($type) {
            Type::AGENT_TOOLSET_20260401, 'agent_toolset_20260401' => BetaManagedAgentsAgentToolset20260401Params::with(
                // @phpstan-ignore argument.type
                configs: $configs,
                // @phpstan-ignore argument.type
                defaultConfig: $defaultConfig,
            ),
            Type::MCP_TOOLSET, 'mcp_toolset' => BetaManagedAgentsMCPToolsetParams::with(
                mcpServerName: $mcpServerName ?? throw new \ArgumentCountError(
                    '$mcpServerName is required'
                ),
                // @phpstan-ignore argument.type
                configs: $configs,
                // @phpstan-ignore argument.type
                defaultConfig: $defaultConfig,
            ),
            Type::CUSTOM, 'custom' => BetaManagedAgentsCustomToolParams::with(
                description: $description ?? throw new \ArgumentCountError(
                    '$description is required'
                ),
                inputSchema: $inputSchema ?? throw new \ArgumentCountError(
                    '$inputSchema is required'
                ),
                name: $name ?? throw new \ArgumentCountError(
                    '$name is required'
                ),
                permissionPolicy: $permissionPolicy,
            ),
            Type::MEMORY_TOOLSET_20261030, 'memory_toolset_20261030' => ManagedAgentsMemoryToolset20261030Params::with(
                // @phpstan-ignore argument.type
                configs: $configs,
                // @phpstan-ignore argument.type
                defaultConfig: $defaultConfig,
            ),
            default => throw new \UnhandledMatchError(
                sprintf('Unhandled match case %s', var_export($type, true))
            ),
        };
    }
}
