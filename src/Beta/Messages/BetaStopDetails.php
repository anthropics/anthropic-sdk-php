<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-import-type BetaRefusalStopDetailsShape from \Anthropic\Beta\Messages\BetaRefusalStopDetails
 * @phpstan-import-type BetaPauseStopDetailsShape from \Anthropic\Beta\Messages\BetaPauseStopDetails
 * @phpstan-import-type BetaMaxTokensStopDetailsShape from \Anthropic\Beta\Messages\BetaMaxTokensStopDetails
 * @phpstan-import-type BetaServerTimeoutStopDetailsShape from \Anthropic\Beta\Messages\BetaServerTimeoutStopDetails
 * @phpstan-import-type BetaEndTurnStopDetailsShape from \Anthropic\Beta\Messages\BetaEndTurnStopDetails
 * @phpstan-import-type BetaToolUseStopDetailsShape from \Anthropic\Beta\Messages\BetaToolUseStopDetails
 * @phpstan-import-type BetaStopSequenceStopDetailsShape from \Anthropic\Beta\Messages\BetaStopSequenceStopDetails
 * @phpstan-import-type BetaCompactionStopDetailsShape from \Anthropic\Beta\Messages\BetaCompactionStopDetails
 * @phpstan-import-type BetaModelContextWindowExceededStopDetailsShape from \Anthropic\Beta\Messages\BetaModelContextWindowExceededStopDetails
 * @phpstan-import-type BetaSchemaEnforcementFailedStopDetailsShape from \Anthropic\Beta\Messages\BetaSchemaEnforcementFailedStopDetails
 *
 * @phpstan-type BetaStopDetailsVariants = BetaRefusalStopDetails|BetaPauseStopDetails|BetaMaxTokensStopDetails|BetaServerTimeoutStopDetails|BetaEndTurnStopDetails|BetaToolUseStopDetails|BetaStopSequenceStopDetails|BetaCompactionStopDetails|BetaModelContextWindowExceededStopDetails|BetaSchemaEnforcementFailedStopDetails
 * @phpstan-type BetaStopDetailsShape = BetaStopDetailsVariants|BetaRefusalStopDetailsShape|BetaPauseStopDetailsShape|BetaMaxTokensStopDetailsShape|BetaServerTimeoutStopDetailsShape|BetaEndTurnStopDetailsShape|BetaToolUseStopDetailsShape|BetaStopSequenceStopDetailsShape|BetaCompactionStopDetailsShape|BetaModelContextWindowExceededStopDetailsShape|BetaSchemaEnforcementFailedStopDetailsShape
 */
final class BetaStopDetails implements ConverterSource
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
            'refusal' => BetaRefusalStopDetails::class,
            'pause_turn' => BetaPauseStopDetails::class,
            'max_tokens' => BetaMaxTokensStopDetails::class,
            'server_timeout' => BetaServerTimeoutStopDetails::class,
            'end_turn' => BetaEndTurnStopDetails::class,
            'tool_use' => BetaToolUseStopDetails::class,
            'stop_sequence' => BetaStopSequenceStopDetails::class,
            'compaction' => BetaCompactionStopDetails::class,
            'model_context_window_exceeded' => BetaModelContextWindowExceededStopDetails::class,
            'schema_enforcement_failed' => BetaSchemaEnforcementFailedStopDetails::class,
        ];
    }
}
