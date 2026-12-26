<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\SpendLimits;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * What the revert does: restore the member's earlier per-user amount, or remove this limit so an inherited one applies again.
 *
 * @phpstan-import-type SpendLimitAutoRaiseRevertsToAmountShape from \Anthropic\Beta\Organization\SpendLimits\SpendLimitAutoRaiseRevertsToAmount
 * @phpstan-import-type SpendLimitAutoRaiseRevertsToInheritedShape from \Anthropic\Beta\Organization\SpendLimits\SpendLimitAutoRaiseRevertsToInherited
 *
 * @phpstan-type SpendLimitAutoRaiseRevertsToVariants = SpendLimitAutoRaiseRevertsToAmount|SpendLimitAutoRaiseRevertsToInherited
 * @phpstan-type SpendLimitAutoRaiseRevertsToShape = SpendLimitAutoRaiseRevertsToVariants|SpendLimitAutoRaiseRevertsToAmountShape|SpendLimitAutoRaiseRevertsToInheritedShape
 */
final class SpendLimitAutoRaiseRevertsTo implements ConverterSource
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
            'amount' => SpendLimitAutoRaiseRevertsToAmount::class,
            'inherited' => SpendLimitAutoRaiseRevertsToInherited::class,
        ];
    }
}
