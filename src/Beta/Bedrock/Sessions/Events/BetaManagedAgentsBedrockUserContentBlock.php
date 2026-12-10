<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockUserContentBlock\Type;
use Anthropic\Beta\Sessions\Events\ManagedAgentsBase64DocumentSource;
use Anthropic\Beta\Sessions\Events\ManagedAgentsBase64ImageSource;
use Anthropic\Beta\Sessions\Events\ManagedAgentsPlainTextDocumentSource;
use Anthropic\Beta\Sessions\Events\ManagedAgentsTextBlock;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * Content block in a user message. Can be `text`, `image`, or `document`.
 *
 * @phpstan-import-type ManagedAgentsTextBlockShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsTextBlock
 * @phpstan-import-type BetaManagedAgentsBedrockImageBlockShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockImageBlock
 * @phpstan-import-type BetaManagedAgentsBedrockDocumentBlockShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockDocumentBlock
 * @phpstan-import-type ManagedAgentsBase64ImageSourceShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsBase64ImageSource
 * @phpstan-import-type BetaManagedAgentsBedrockDocumentSourceShape from \Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockDocumentSource
 *
 * @phpstan-type BetaManagedAgentsBedrockUserContentBlockVariants = ManagedAgentsTextBlock|BetaManagedAgentsBedrockImageBlock|BetaManagedAgentsBedrockDocumentBlock
 * @phpstan-type BetaManagedAgentsBedrockUserContentBlockShape = BetaManagedAgentsBedrockUserContentBlockVariants|ManagedAgentsTextBlockShape|BetaManagedAgentsBedrockImageBlockShape|BetaManagedAgentsBedrockDocumentBlockShape
 */
final class BetaManagedAgentsBedrockUserContentBlock implements ConverterSource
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
            'text' => ManagedAgentsTextBlock::class,
            'image' => BetaManagedAgentsBedrockImageBlock::class,
            'document' => BetaManagedAgentsBedrockDocumentBlock::class,
        ];
    }

    /**
     * Constructs the variant whose `type` matches the given value, forwarding the remaining arguments to its own `with()`.
     *
     * @param ($type is Type::IMAGE|'image' ? ManagedAgentsBase64ImageSource|ManagedAgentsBase64ImageSourceShape|null : BetaManagedAgentsBedrockDocumentSourceShape|null) $source
     *
     * @return ($type is Type::TEXT|'text' ? ManagedAgentsTextBlock : ($type is Type::IMAGE|'image' ? BetaManagedAgentsBedrockImageBlock : ($type is Type::DOCUMENT|'document' ? BetaManagedAgentsBedrockDocumentBlock : ManagedAgentsTextBlock|BetaManagedAgentsBedrockImageBlock|BetaManagedAgentsBedrockDocumentBlock)))
     *
     * @throws \UnhandledMatchError
     */
    public static function with(
        Type|string $type,
        ?string $text = null,
        ManagedAgentsBase64ImageSource|array|ManagedAgentsBase64DocumentSource|ManagedAgentsPlainTextDocumentSource|null $source = null,
        ?string $context = null,
        ?string $title = null,
    ): ManagedAgentsTextBlock|BetaManagedAgentsBedrockImageBlock|BetaManagedAgentsBedrockDocumentBlock {
        return match ($type) {
            Type::TEXT, 'text' => ManagedAgentsTextBlock::with(
                text: $text ?? throw new \ArgumentCountError(
                    '$text is required'
                ),
            ),
            Type::IMAGE, 'image' => BetaManagedAgentsBedrockImageBlock::with(
                // @phpstan-ignore argument.type
                source: $source ?? throw new \ArgumentCountError(
                    '$source is required'
                ),
            ),
            Type::DOCUMENT, 'document' => BetaManagedAgentsBedrockDocumentBlock::with(
                // @phpstan-ignore argument.type
                source: $source ?? throw new \ArgumentCountError(
                    '$source is required'
                ),
                context: $context,
                title: $title,
            ),
            default => throw new \UnhandledMatchError(
                sprintf('Unhandled match case %s', var_export($type, true))
            ),
        };
    }
}
