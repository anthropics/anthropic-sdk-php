<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-import-type BetaResumptionAvailableOnOtherModelShape from \Anthropic\Beta\Messages\BetaResumptionAvailableOnOtherModel
 * @phpstan-import-type BetaResumptionUnavailableShape from \Anthropic\Beta\Messages\BetaResumptionUnavailable
 *
 * @phpstan-type BetaRefusalStopDetailsResumptionVariants = BetaResumptionAvailableOnOtherModel|BetaResumptionUnavailable
 * @phpstan-type BetaRefusalStopDetailsResumptionShape = BetaRefusalStopDetailsResumptionVariants|BetaResumptionAvailableOnOtherModelShape|BetaResumptionUnavailableShape
 */
final class BetaRefusalStopDetailsResumption implements ConverterSource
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
            'available_on_other_model' => BetaResumptionAvailableOnOtherModel::class,
            'unavailable' => BetaResumptionUnavailable::class,
        ];
    }
}
