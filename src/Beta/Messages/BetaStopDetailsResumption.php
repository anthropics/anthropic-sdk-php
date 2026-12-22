<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-import-type BetaResumptionAvailableShape from \Anthropic\Beta\Messages\BetaResumptionAvailable
 * @phpstan-import-type BetaResumptionUnavailableShape from \Anthropic\Beta\Messages\BetaResumptionUnavailable
 *
 * @phpstan-type BetaStopDetailsResumptionVariants = BetaResumptionAvailable|BetaResumptionUnavailable
 * @phpstan-type BetaStopDetailsResumptionShape = BetaStopDetailsResumptionVariants|BetaResumptionAvailableShape|BetaResumptionUnavailableShape
 */
final class BetaStopDetailsResumption implements ConverterSource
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
            'available' => BetaResumptionAvailable::class,
            'unavailable' => BetaResumptionUnavailable::class,
        ];
    }
}
