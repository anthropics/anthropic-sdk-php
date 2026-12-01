<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Agents\BedrockAgentUpdateParams;

use Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockModelConfigParams;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * Model identifier. Amazon Bedrock takes an inference profile ID, such as `us.anthropic.claude-sonnet-5-5`. The prefix of the ID, such as `us.`, `eu.` or `global.`, decides where the model runs. Amazon Bedrock refuses these with a 400 error: a Claude model name (`claude-sonnet-5-5`), an ID with no geography prefix (`anthropic.claude-sonnet-5-5`) and an inference profile ARN. Send the inference profile ID as a string, or as `id` in an object. Full replacement. Omit to preserve. Cannot be cleared.
 *
 * @phpstan-import-type ManagedAgentsBedrockModelConfigParamsShape from \Anthropic\Beta\Bedrock\Agents\ManagedAgentsBedrockModelConfigParams
 *
 * @phpstan-type ModelVariants = string|ManagedAgentsBedrockModelConfigParams
 * @phpstan-type ModelShape = ModelVariants|ManagedAgentsBedrockModelConfigParamsShape
 */
final class Model implements ConverterSource
{
    use SdkUnion;

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [ManagedAgentsBedrockModelConfigParams::class, 'string'];
    }
}
