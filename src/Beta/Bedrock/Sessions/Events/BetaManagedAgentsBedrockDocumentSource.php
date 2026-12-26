<?php

declare(strict_types=1);

namespace Anthropic\Beta\Bedrock\Sessions\Events;

use Anthropic\Beta\Bedrock\Sessions\Events\BetaManagedAgentsBedrockDocumentSource\Type;
use Anthropic\Beta\Sessions\Events\ManagedAgentsBase64DocumentSource;
use Anthropic\Beta\Sessions\Events\ManagedAgentsPlainTextDocumentSource;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * Union type for document source variants on Amazon Bedrock.
 *
 * @phpstan-import-type ManagedAgentsBase64DocumentSourceShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsBase64DocumentSource
 * @phpstan-import-type ManagedAgentsPlainTextDocumentSourceShape from \Anthropic\Beta\Sessions\Events\ManagedAgentsPlainTextDocumentSource
 *
 * @phpstan-type BetaManagedAgentsBedrockDocumentSourceVariants = ManagedAgentsBase64DocumentSource|ManagedAgentsPlainTextDocumentSource
 * @phpstan-type BetaManagedAgentsBedrockDocumentSourceShape = BetaManagedAgentsBedrockDocumentSourceVariants|ManagedAgentsBase64DocumentSourceShape|ManagedAgentsPlainTextDocumentSourceShape
 */
final class BetaManagedAgentsBedrockDocumentSource implements ConverterSource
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
            'base64' => ManagedAgentsBase64DocumentSource::class,
            'text' => ManagedAgentsPlainTextDocumentSource::class,
        ];
    }

    /**
     * Constructs the variant whose `type` matches the given value, forwarding the remaining arguments to its own `with()`.
     *
     * @return ($type is Type::BASE64|'base64' ? ManagedAgentsBase64DocumentSource : ($type is Type::TEXT|'text' ? ManagedAgentsPlainTextDocumentSource : ManagedAgentsBase64DocumentSource|ManagedAgentsPlainTextDocumentSource))
     *
     * @throws \UnhandledMatchError
     */
    public static function with(
        Type|string $type,
        string $data,
        ?string $mediaType = null,
    ): ManagedAgentsBase64DocumentSource|ManagedAgentsPlainTextDocumentSource {
        return match ($type) {
            Type::BASE64, 'base64' => ManagedAgentsBase64DocumentSource::with(
                data: $data,
                mediaType: $mediaType ?? throw new \ArgumentCountError(
                    '$mediaType is required'
                ),
            ),
            Type::TEXT, 'text' => ManagedAgentsPlainTextDocumentSource::with(
                data: $data
            ),
            default => throw new \UnhandledMatchError(
                sprintf('Unhandled match case %s', var_export($type, true))
            ),
        };
    }
}
