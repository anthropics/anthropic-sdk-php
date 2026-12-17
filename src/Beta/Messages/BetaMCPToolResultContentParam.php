<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Beta\Messages\BetaMCPToolResultContentParam\Type;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-import-type BetaTextBlockParamShape from \Anthropic\Beta\Messages\BetaTextBlockParam
 * @phpstan-import-type BetaMCPToolResultImageBlockParamShape from \Anthropic\Beta\Messages\BetaMCPToolResultImageBlockParam
 * @phpstan-import-type BetaCacheControlEphemeralShape from \Anthropic\Beta\Messages\BetaCacheControlEphemeral
 * @phpstan-import-type BetaTextCitationParamShape from \Anthropic\Beta\Messages\BetaTextCitationParam
 * @phpstan-import-type BetaBase64ImageSourceShape from \Anthropic\Beta\Messages\BetaBase64ImageSource
 * @phpstan-import-type BetaImageTransformationsParamShape from \Anthropic\Beta\Messages\BetaImageTransformationsParam
 *
 * @phpstan-type BetaMCPToolResultContentParamVariants = BetaTextBlockParam|BetaMCPToolResultImageBlockParam
 * @phpstan-type BetaMCPToolResultContentParamShape = BetaMCPToolResultContentParamVariants|BetaTextBlockParamShape|BetaMCPToolResultImageBlockParamShape
 */
final class BetaMCPToolResultContentParam implements ConverterSource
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
            'text' => BetaTextBlockParam::class,
            'image' => BetaMCPToolResultImageBlockParam::class,
        ];
    }

    /**
     * Constructs the variant whose `type` matches the given value, forwarding the remaining arguments to its own `with()`.
     *
     * @param BetaCacheControlEphemeral|BetaCacheControlEphemeralShape|null $cacheControl
     * @param list<BetaTextCitationParamShape>|null $citations
     * @param BetaBase64ImageSource|BetaBase64ImageSourceShape|null $source
     * @param BetaImageTransformationsParam|BetaImageTransformationsParamShape|null $transformations
     *
     * @return ($type is Type::TEXT|'text' ? BetaTextBlockParam : ($type is Type::IMAGE|'image' ? BetaMCPToolResultImageBlockParam : BetaTextBlockParam|BetaMCPToolResultImageBlockParam))
     *
     * @throws \UnhandledMatchError
     */
    public static function with(
        Type|string $type,
        ?string $text = null,
        BetaCacheControlEphemeral|array|null $cacheControl = null,
        ?array $citations = null,
        BetaBase64ImageSource|array|null $source = null,
        BetaImageTransformationsParam|array|null $transformations = null,
    ): BetaTextBlockParam|BetaMCPToolResultImageBlockParam {
        return match ($type) {
            Type::TEXT, 'text' => BetaTextBlockParam::with(
                text: $text ?? throw new \ArgumentCountError(
                    '$text is required'
                ),
                cacheControl: $cacheControl,
                citations: $citations,
            ),
            Type::IMAGE, 'image' => BetaMCPToolResultImageBlockParam::with(
                source: $source ?? throw new \ArgumentCountError(
                    '$source is required'
                ),
                transformations: $transformations,
            ),
            default => throw new \UnhandledMatchError(
                sprintf('Unhandled match case %s', var_export($type, true))
            ),
        };
    }
}
