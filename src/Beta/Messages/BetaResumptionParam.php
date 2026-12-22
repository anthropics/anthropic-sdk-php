<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Beta\Messages\BetaResumptionParam\Type;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-import-type BetaResumptionEnabledShape from \Anthropic\Beta\Messages\BetaResumptionEnabled
 * @phpstan-import-type BetaResumptionDisabledShape from \Anthropic\Beta\Messages\BetaResumptionDisabled
 *
 * @phpstan-type BetaResumptionParamVariants = BetaResumptionEnabled|BetaResumptionDisabled
 * @phpstan-type BetaResumptionParamShape = BetaResumptionParamVariants|BetaResumptionEnabledShape|BetaResumptionDisabledShape
 */
final class BetaResumptionParam implements ConverterSource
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
            'enabled' => BetaResumptionEnabled::class,
            'disabled' => BetaResumptionDisabled::class,
        ];
    }

    /**
     * Constructs the variant whose `type` matches the given value, forwarding the remaining arguments to its own `with()`.
     *
     * @return ($type is Type::ENABLED|'enabled' ? BetaResumptionEnabled : ($type is Type::DISABLED|'disabled' ? BetaResumptionDisabled : BetaResumptionEnabled|BetaResumptionDisabled))
     *
     * @throws \UnhandledMatchError
     */
    public static function with(
        Type|string $type,
        ?string $token = null,
    ): BetaResumptionEnabled|BetaResumptionDisabled {
        return match ($type) {
            Type::ENABLED, 'enabled' => BetaResumptionEnabled::with(
                token: $token
            ),
            Type::DISABLED, 'disabled' => BetaResumptionDisabled::with(),
            default => throw new \UnhandledMatchError(
                sprintf('Unhandled match case %s', var_export($type, true))
            ),
        };
    }
}
