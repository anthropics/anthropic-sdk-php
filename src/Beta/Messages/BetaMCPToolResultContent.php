<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-import-type BetaTextBlockShape from \Anthropic\Beta\Messages\BetaTextBlock
 * @phpstan-import-type BetaMCPToolResultImageBlockShape from \Anthropic\Beta\Messages\BetaMCPToolResultImageBlock
 *
 * @phpstan-type BetaMCPToolResultContentVariants = BetaTextBlock|BetaMCPToolResultImageBlock
 * @phpstan-type BetaMCPToolResultContentShape = BetaMCPToolResultContentVariants|BetaTextBlockShape|BetaMCPToolResultImageBlockShape
 */
final class BetaMCPToolResultContent implements ConverterSource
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
            'text' => BetaTextBlock::class,
            'image' => BetaMCPToolResultImageBlock::class,
        ];
    }
}
