<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockEventParams\Type;
use Anthropic\Beta\Sessions\BetaManagedAgentsSystemContentBlock;
use Anthropic\Beta\Sessions\Events\ManagedAgentsSystemMessageEventParams;
use Anthropic\Beta\Sessions\Events\ManagedAgentsUserCustomToolResultEventParams;
use Anthropic\Beta\Sessions\Events\ManagedAgentsUserInterruptEventParams;
use Anthropic\Beta\Sessions\Events\ManagedAgentsUserToolConfirmationEventParams;
use Anthropic\Beta\Sessions\Events\ManagedAgentsUserToolConfirmationEventParams\Result;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * Union type for event parameters that can be sent to a session on Amazon Bedrock.
 *
 * @phpstan-import-type BetaManagedAgentsBedrockUserMessageEventParamsShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserMessageEventParams
 * @phpstan-import-type ManagedAgentsUserInterruptEventParamsShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsUserInterruptEventParams
 * @phpstan-import-type ManagedAgentsUserToolConfirmationEventParamsShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsUserToolConfirmationEventParams
 * @phpstan-import-type ManagedAgentsUserCustomToolResultEventParamsShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsUserCustomToolResultEventParams
 * @phpstan-import-type ManagedAgentsSystemMessageEventParamsShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsSystemMessageEventParams
 * @phpstan-import-type BetaManagedAgentsBedrockUserMCPElicitationResponseEventParamsShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserMCPElicitationResponseEventParams
 * @phpstan-import-type BetaManagedAgentsBedrockUserContentBlockShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserContentBlock
 * @phpstan-import-type ContentShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsUserCustomToolResultEventParams\Content
 * @phpstan-import-type BetaManagedAgentsSystemContentBlockShape from \Anthropic\Beta\Sessions\BetaManagedAgentsSystemContentBlock
 * @phpstan-import-type BetaManagedAgentsBedrockMCPElicitationResponseShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockMCPElicitationResponse
 *
 * @phpstan-type BetaManagedAgentsBedrockEventParamsVariants = BetaManagedAgentsBedrockUserMessageEventParams|ManagedAgentsUserInterruptEventParams|ManagedAgentsUserToolConfirmationEventParams|ManagedAgentsUserCustomToolResultEventParams|ManagedAgentsSystemMessageEventParams|BetaManagedAgentsBedrockUserMCPElicitationResponseEventParams
 * @phpstan-type BetaManagedAgentsBedrockEventParamsShape = BetaManagedAgentsBedrockEventParamsVariants|BetaManagedAgentsBedrockUserMessageEventParamsShape|ManagedAgentsUserInterruptEventParamsShape|ManagedAgentsUserToolConfirmationEventParamsShape|ManagedAgentsUserCustomToolResultEventParamsShape|ManagedAgentsSystemMessageEventParamsShape|BetaManagedAgentsBedrockUserMCPElicitationResponseEventParamsShape
 */
final class BetaManagedAgentsBedrockEventParams implements ConverterSource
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
            'user.message' => BetaManagedAgentsBedrockUserMessageEventParams::class,
            'user.interrupt' => ManagedAgentsUserInterruptEventParams::class,
            'user.tool_confirmation' => ManagedAgentsUserToolConfirmationEventParams::class,
            'user.custom_tool_result' => ManagedAgentsUserCustomToolResultEventParams::class,
            'system.message' => ManagedAgentsSystemMessageEventParams::class,
            'user.mcp_elicitation_response' => BetaManagedAgentsBedrockUserMCPElicitationResponseEventParams::class,
        ];
    }

    /**
     * Constructs the variant whose `type` matches the given value, forwarding the remaining arguments to its own `with()`.
     *
     * @param ($type is Type::USER_MESSAGE|'user.message' ? list<BetaManagedAgentsBedrockUserContentBlockShape>|null : ($type is Type::USER_CUSTOM_TOOL_RESULT|'user.custom_tool_result' ? list<ContentShape>|null : list<BetaManagedAgentsSystemContentBlock|BetaManagedAgentsSystemContentBlockShape>|null)) $content
     * @param Result|value-of<Result>|null $result
     * @param BetaManagedAgentsBedrockMCPElicitationResponseShape|null $response
     *
     * @return ($type is Type::USER_MESSAGE|'user.message' ? BetaManagedAgentsBedrockUserMessageEventParams : ($type is Type::USER_INTERRUPT|'user.interrupt' ? ManagedAgentsUserInterruptEventParams : ($type is Type::USER_TOOL_CONFIRMATION|'user.tool_confirmation' ? ManagedAgentsUserToolConfirmationEventParams : ($type is Type::USER_CUSTOM_TOOL_RESULT|'user.custom_tool_result' ? ManagedAgentsUserCustomToolResultEventParams : ($type is Type::SYSTEM_MESSAGE|'system.message' ? ManagedAgentsSystemMessageEventParams : ($type is Type::USER_MCP_ELICITATION_RESPONSE|'user.mcp_elicitation_response' ? BetaManagedAgentsBedrockUserMCPElicitationResponseEventParams : BetaManagedAgentsBedrockUserMessageEventParams|ManagedAgentsUserInterruptEventParams|ManagedAgentsUserToolConfirmationEventParams|ManagedAgentsUserCustomToolResultEventParams|ManagedAgentsSystemMessageEventParams|BetaManagedAgentsBedrockUserMCPElicitationResponseEventParams))))))
     *
     * @throws \UnhandledMatchError
     */
    public static function with(
        Type|string $type,
        ?array $content = null,
        ?string $sessionThreadID = null,
        Result|string|null $result = null,
        ?string $toolUseID = null,
        ?string $denyMessage = null,
        ?string $customToolUseID = null,
        ?bool $isError = null,
        ?string $mcpElicitationID = null,
        BetaManagedAgentsBedrockMCPElicitationAccept|array|BetaManagedAgentsBedrockMCPElicitationDecline|BetaManagedAgentsBedrockMCPElicitationCancel|null $response = null,
    ): BetaManagedAgentsBedrockUserMessageEventParams|ManagedAgentsUserInterruptEventParams|ManagedAgentsUserToolConfirmationEventParams|ManagedAgentsUserCustomToolResultEventParams|ManagedAgentsSystemMessageEventParams|BetaManagedAgentsBedrockUserMCPElicitationResponseEventParams {
        return match ($type) {
            Type::USER_MESSAGE, 'user.message' => BetaManagedAgentsBedrockUserMessageEventParams::with(
                // @phpstan-ignore argument.type
                content: $content ?? throw new \ArgumentCountError(
                    '$content is required'
                ),
            ),
            Type::USER_INTERRUPT, 'user.interrupt' => ManagedAgentsUserInterruptEventParams::with(
                sessionThreadID: $sessionThreadID
            ),
            Type::USER_TOOL_CONFIRMATION, 'user.tool_confirmation' => ManagedAgentsUserToolConfirmationEventParams::with(
                result: $result ?? throw new \ArgumentCountError(
                    '$result is required'
                ),
                toolUseID: $toolUseID ?? throw new \ArgumentCountError(
                    '$toolUseID is required'
                ),
                denyMessage: $denyMessage,
            ),
            Type::USER_CUSTOM_TOOL_RESULT, 'user.custom_tool_result' => ManagedAgentsUserCustomToolResultEventParams::with(
                customToolUseID: $customToolUseID ?? throw new \ArgumentCountError(
                    '$customToolUseID is required'
                ),
                // @phpstan-ignore argument.type
                content: $content,
                isError: $isError,
            ),
            Type::SYSTEM_MESSAGE, 'system.message' => ManagedAgentsSystemMessageEventParams::with(
                // @phpstan-ignore argument.type
                content: $content ?? throw new \ArgumentCountError(
                    '$content is required'
                ),
            ),
            Type::USER_MCP_ELICITATION_RESPONSE, 'user.mcp_elicitation_response' => BetaManagedAgentsBedrockUserMCPElicitationResponseEventParams::with(
                mcpElicitationID: $mcpElicitationID ?? throw new \ArgumentCountError(
                    '$mcpElicitationID is required'
                ),
                response: $response ?? throw new \ArgumentCountError(
                    '$response is required'
                ),
            ),
            default => throw new \UnhandledMatchError(
                sprintf('Unhandled match case %s', var_export($type, true))
            ),
        };
    }
}
