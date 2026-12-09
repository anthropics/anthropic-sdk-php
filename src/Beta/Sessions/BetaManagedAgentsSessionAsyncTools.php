<?php

declare(strict_types=1);

namespace Anthropic\Beta\Sessions;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * Whether the agent can keep working and respond to messages while its tool calls run. Open union: clients must tolerate unknown variants.
 *
 * @phpstan-import-type BetaManagedAgentsSessionAsyncToolsEnabledShape from \Anthropic\Beta\Sessions\BetaManagedAgentsSessionAsyncToolsEnabled
 * @phpstan-import-type BetaManagedAgentsSessionAsyncToolsDisabledShape from \Anthropic\Beta\Sessions\BetaManagedAgentsSessionAsyncToolsDisabled
 *
 * @phpstan-type BetaManagedAgentsSessionAsyncToolsVariants = BetaManagedAgentsSessionAsyncToolsEnabled|BetaManagedAgentsSessionAsyncToolsDisabled
 * @phpstan-type BetaManagedAgentsSessionAsyncToolsShape = BetaManagedAgentsSessionAsyncToolsVariants|BetaManagedAgentsSessionAsyncToolsEnabledShape|BetaManagedAgentsSessionAsyncToolsDisabledShape
 */
final class BetaManagedAgentsSessionAsyncTools implements ConverterSource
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
            'enabled' => BetaManagedAgentsSessionAsyncToolsEnabled::class,
            'disabled' => BetaManagedAgentsSessionAsyncToolsDisabled::class,
        ];
    }
}
