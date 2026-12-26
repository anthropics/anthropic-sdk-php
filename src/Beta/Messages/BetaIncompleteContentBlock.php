<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-import-type BetaIncompleteTextBlockShape from \Anthropic\Beta\Messages\BetaIncompleteTextBlock
 * @phpstan-import-type BetaIncompleteThinkingBlockShape from \Anthropic\Beta\Messages\BetaIncompleteThinkingBlock
 * @phpstan-import-type BetaIncompleteToolUseBlockShape from \Anthropic\Beta\Messages\BetaIncompleteToolUseBlock
 * @phpstan-import-type BetaIncompleteServerToolUseBlockShape from \Anthropic\Beta\Messages\BetaIncompleteServerToolUseBlock
 * @phpstan-import-type BetaIncompleteMCPToolUseBlockShape from \Anthropic\Beta\Messages\BetaIncompleteMCPToolUseBlock
 *
 * @phpstan-type BetaIncompleteContentBlockVariants = BetaIncompleteTextBlock|BetaIncompleteThinkingBlock|BetaIncompleteToolUseBlock|BetaIncompleteServerToolUseBlock|BetaIncompleteMCPToolUseBlock
 * @phpstan-type BetaIncompleteContentBlockShape = BetaIncompleteContentBlockVariants|BetaIncompleteTextBlockShape|BetaIncompleteThinkingBlockShape|BetaIncompleteToolUseBlockShape|BetaIncompleteServerToolUseBlockShape|BetaIncompleteMCPToolUseBlockShape
 */
final class BetaIncompleteContentBlock implements ConverterSource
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
            'incomplete_text' => BetaIncompleteTextBlock::class,
            'incomplete_thinking' => BetaIncompleteThinkingBlock::class,
            'incomplete_tool_use' => BetaIncompleteToolUseBlock::class,
            'incomplete_server_tool_use' => BetaIncompleteServerToolUseBlock::class,
            'incomplete_mcp_tool_use' => BetaIncompleteMCPToolUseBlock::class,
        ];
    }
}
