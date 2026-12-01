<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSystemMessageEvent;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * Union type for events that can be sent to a session on Amazon Bedrock, as the server returns them.
 *
 * @phpstan-import-type BetaManagedAgentsBedrockUserMessageEventShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserMessageEvent
 * @phpstan-import-type BetaManagedAgentsBedrockUserInterruptEventShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserInterruptEvent
 * @phpstan-import-type BetaManagedAgentsBedrockUserToolConfirmationEventShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserToolConfirmationEvent
 * @phpstan-import-type BetaManagedAgentsBedrockUserCustomToolResultEventShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserCustomToolResultEvent
 * @phpstan-import-type ManagedAgentsBedrockSystemMessageEventShape from \Anthropic\Beta\Bedrock\Sessions\ManagedAgentsBedrockSystemMessageEvent
 * @phpstan-import-type BetaManagedAgentsBedrockUserMCPElicitationResponseEventShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserMCPElicitationResponseEvent
 *
 * @phpstan-type BetaManagedAgentsBedrockInputEventVariants = BetaManagedAgentsBedrockUserMessageEvent|BetaManagedAgentsBedrockUserInterruptEvent|BetaManagedAgentsBedrockUserToolConfirmationEvent|BetaManagedAgentsBedrockUserCustomToolResultEvent|ManagedAgentsBedrockSystemMessageEvent|BetaManagedAgentsBedrockUserMCPElicitationResponseEvent
 * @phpstan-type BetaManagedAgentsBedrockInputEventShape = BetaManagedAgentsBedrockInputEventVariants|BetaManagedAgentsBedrockUserMessageEventShape|BetaManagedAgentsBedrockUserInterruptEventShape|BetaManagedAgentsBedrockUserToolConfirmationEventShape|BetaManagedAgentsBedrockUserCustomToolResultEventShape|ManagedAgentsBedrockSystemMessageEventShape|BetaManagedAgentsBedrockUserMCPElicitationResponseEventShape
 */
final class BetaManagedAgentsBedrockInputEvent implements ConverterSource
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
            'user.message' => BetaManagedAgentsBedrockUserMessageEvent::class,
            'user.interrupt' => BetaManagedAgentsBedrockUserInterruptEvent::class,
            'user.tool_confirmation' => BetaManagedAgentsBedrockUserToolConfirmationEvent::class,
            'user.custom_tool_result' => BetaManagedAgentsBedrockUserCustomToolResultEvent::class,
            'system.message' => ManagedAgentsBedrockSystemMessageEvent::class,
            'user.mcp_elicitation_response' => BetaManagedAgentsBedrockUserMCPElicitationResponseEvent::class,
        ];
    }
}
