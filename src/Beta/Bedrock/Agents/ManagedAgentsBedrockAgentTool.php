<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents;

use Anthropic\Beta\Agents\BetaManagedAgentsAgentToolset20260401;
use Anthropic\Beta\Agents\BetaManagedAgentsCustomTool;
use Anthropic\Beta\Agents\BetaManagedAgentsMCPToolset;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * Union type for tool configurations returned in API responses on Amazon Bedrock.
 *
 * @phpstan-import-type BetaManagedAgentsAgentToolset20260401Shape from \Anthropic\Beta\Agents\BetaManagedAgentsAgentToolset20260401
 * @phpstan-import-type BetaManagedAgentsMCPToolsetShape from \Anthropic\Beta\Agents\BetaManagedAgentsMCPToolset
 * @phpstan-import-type BetaManagedAgentsCustomToolShape from \Anthropic\Beta\Agents\BetaManagedAgentsCustomTool
 * @phpstan-import-type ManagedAgentsMemoryToolset20261030Shape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsMemoryToolset20261030
 *
 * @phpstan-type ManagedAgentsBedrockAgentToolVariants = BetaManagedAgentsAgentToolset20260401|BetaManagedAgentsMCPToolset|BetaManagedAgentsCustomTool|ManagedAgentsMemoryToolset20261030
 * @phpstan-type ManagedAgentsBedrockAgentToolShape = ManagedAgentsBedrockAgentToolVariants|BetaManagedAgentsAgentToolset20260401Shape|BetaManagedAgentsMCPToolsetShape|BetaManagedAgentsCustomToolShape|ManagedAgentsMemoryToolset20261030Shape
 */
final class ManagedAgentsBedrockAgentTool implements ConverterSource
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
            'agent_toolset_20260401' => BetaManagedAgentsAgentToolset20260401::class,
            'mcp_toolset' => BetaManagedAgentsMCPToolset::class,
            'custom' => BetaManagedAgentsCustomTool::class,
            'memory_toolset_20261030' => ManagedAgentsMemoryToolset20261030::class,
        ];
    }
}
