<?php

declare(strict_types=1);

namespace Anthropic\Beta\Sessions;

use Anthropic\Beta\Sessions\BetaManagedAgentsSessionAsyncToolsParams\Type;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * Whether the agent can keep working and respond to messages while its tool calls run.
 *
 * @phpstan-import-type BetaManagedAgentsSessionAsyncToolsEnabledParamsShape from \Anthropic\Beta\Sessions\BetaManagedAgentsSessionAsyncToolsEnabledParams
 * @phpstan-import-type BetaManagedAgentsSessionAsyncToolsDisabledParamsShape from \Anthropic\Beta\Sessions\BetaManagedAgentsSessionAsyncToolsDisabledParams
 *
 * @phpstan-type BetaManagedAgentsSessionAsyncToolsParamsVariants = BetaManagedAgentsSessionAsyncToolsEnabledParams|BetaManagedAgentsSessionAsyncToolsDisabledParams
 * @phpstan-type BetaManagedAgentsSessionAsyncToolsParamsShape = BetaManagedAgentsSessionAsyncToolsParamsVariants|BetaManagedAgentsSessionAsyncToolsEnabledParamsShape|BetaManagedAgentsSessionAsyncToolsDisabledParamsShape
 */
final class BetaManagedAgentsSessionAsyncToolsParams implements ConverterSource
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
            'enabled' => BetaManagedAgentsSessionAsyncToolsEnabledParams::class,
            'disabled' => BetaManagedAgentsSessionAsyncToolsDisabledParams::class,
        ];
    }

    /**
     * Constructs the variant whose `type` matches the given value, forwarding the remaining arguments to its own `with()`.
     *
     * @return ($type is Type::ENABLED|'enabled' ? BetaManagedAgentsSessionAsyncToolsEnabledParams : ($type is Type::DISABLED|'disabled' ? BetaManagedAgentsSessionAsyncToolsDisabledParams : BetaManagedAgentsSessionAsyncToolsEnabledParams|BetaManagedAgentsSessionAsyncToolsDisabledParams))
     *
     * @throws \UnhandledMatchError
     */
    public static function with(
        Type|string $type
    ): BetaManagedAgentsSessionAsyncToolsEnabledParams|BetaManagedAgentsSessionAsyncToolsDisabledParams {
        return match ($type) {
            Type::ENABLED, 'enabled' => BetaManagedAgentsSessionAsyncToolsEnabledParams::with(),
            Type::DISABLED, 'disabled' => BetaManagedAgentsSessionAsyncToolsDisabledParams::with(),
            default => throw new \UnhandledMatchError(
                sprintf('Unhandled match case %s', var_export($type, true))
            ),
        };
    }
}
