<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\BedrockSessionCreateParams;

use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockAgentWithOverridesParams;
use Anthropic\Beta\Sessions\BetaManagedAgentsAgentParams;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * Agent identifier. Accepts the `agent` ID string, which pins the latest version for the session, or an `agent` object with both id and version specified.
 *
 * @phpstan-import-type BetaManagedAgentsAgentParamsShape from \Anthropic\Beta\Sessions\BetaManagedAgentsAgentParams
 * @phpstan-import-type ManagedAgentsBedrockAgentWithOverridesParamsShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockAgentWithOverridesParams
 *
 * @phpstan-type AgentVariants = string|BetaManagedAgentsAgentParams|ManagedAgentsBedrockAgentWithOverridesParams
 * @phpstan-type AgentShape = AgentVariants|BetaManagedAgentsAgentParamsShape|ManagedAgentsBedrockAgentWithOverridesParamsShape
 */
final class Agent implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [
            BetaManagedAgentsAgentParams::class,
            ManagedAgentsBedrockAgentWithOverridesParams::class,
            'string',
        ];
    }
}
