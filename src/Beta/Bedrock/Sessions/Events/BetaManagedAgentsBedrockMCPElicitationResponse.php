<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockMCPElicitationResponse\Type;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * An answer to an MCP server's request.
 *
 * @phpstan-import-type BetaManagedAgentsBedrockMCPElicitationAcceptShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockMCPElicitationAccept
 * @phpstan-import-type BetaManagedAgentsBedrockMCPElicitationDeclineShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockMCPElicitationDecline
 * @phpstan-import-type BetaManagedAgentsBedrockMCPElicitationCancelShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockMCPElicitationCancel
 *
 * @phpstan-type BetaManagedAgentsBedrockMCPElicitationResponseVariants = BetaManagedAgentsBedrockMCPElicitationAccept|BetaManagedAgentsBedrockMCPElicitationDecline|BetaManagedAgentsBedrockMCPElicitationCancel
 * @phpstan-type BetaManagedAgentsBedrockMCPElicitationResponseShape = BetaManagedAgentsBedrockMCPElicitationResponseVariants|BetaManagedAgentsBedrockMCPElicitationAcceptShape|BetaManagedAgentsBedrockMCPElicitationDeclineShape|BetaManagedAgentsBedrockMCPElicitationCancelShape
 */
final class BetaManagedAgentsBedrockMCPElicitationResponse implements ConverterSource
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
            'accept' => BetaManagedAgentsBedrockMCPElicitationAccept::class,
            'decline' => BetaManagedAgentsBedrockMCPElicitationDecline::class,
            'cancel' => BetaManagedAgentsBedrockMCPElicitationCancel::class,
        ];
    }

    /**
     * Constructs the variant whose `type` matches the given value, forwarding the remaining arguments to its own `with()`.
     *
     * @return ($type is Type::ACCEPT|'accept' ? BetaManagedAgentsBedrockMCPElicitationAccept : ($type is Type::DECLINE|'decline' ? BetaManagedAgentsBedrockMCPElicitationDecline : ($type is Type::CANCEL|'cancel' ? BetaManagedAgentsBedrockMCPElicitationCancel : BetaManagedAgentsBedrockMCPElicitationAccept|BetaManagedAgentsBedrockMCPElicitationDecline|BetaManagedAgentsBedrockMCPElicitationCancel)))
     *
     * @throws \UnhandledMatchError
     */
    public static function with(
        Type|string $type
    ): BetaManagedAgentsBedrockMCPElicitationAccept|BetaManagedAgentsBedrockMCPElicitationDecline|BetaManagedAgentsBedrockMCPElicitationCancel {
        return match ($type) {
            Type::ACCEPT, 'accept' => BetaManagedAgentsBedrockMCPElicitationAccept::with(
            ),
            Type::DECLINE, 'decline' => BetaManagedAgentsBedrockMCPElicitationDecline::with(
            ),
            Type::CANCEL, 'cancel' => BetaManagedAgentsBedrockMCPElicitationCancel::with(
            ),
            default => throw new \UnhandledMatchError(sprintf('Unhandled match case %s', var_export($type, true)))
        };
    }
}
