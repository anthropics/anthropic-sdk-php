<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains;

use Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\BetaClaudeTagBundleDomainAction\Type;
use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * What happens to the requests. More types can be added.
 *
 * @phpstan-import-type BetaClaudeTagBundleDomainAllowShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\BetaClaudeTagBundleDomainAllow
 * @phpstan-import-type BetaClaudeTagBundleDomainBlockShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains\BetaClaudeTagBundleDomainBlock
 *
 * @phpstan-type BetaClaudeTagBundleDomainActionVariants = BetaClaudeTagBundleDomainAllow|BetaClaudeTagBundleDomainBlock
 * @phpstan-type BetaClaudeTagBundleDomainActionShape = BetaClaudeTagBundleDomainActionVariants|BetaClaudeTagBundleDomainAllowShape|BetaClaudeTagBundleDomainBlockShape
 */
final class BetaClaudeTagBundleDomainAction implements ConverterSource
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
            'allow' => BetaClaudeTagBundleDomainAllow::class,
            'block' => BetaClaudeTagBundleDomainBlock::class,
        ];
    }

    /**
     * Constructs the variant whose `type` matches the given value, forwarding the remaining arguments to its own `with()`.
     *
     * @return ($type is Type::ALLOW|'allow' ? BetaClaudeTagBundleDomainAllow : ($type is Type::BLOCK|'block' ? BetaClaudeTagBundleDomainBlock : BetaClaudeTagBundleDomainAllow|BetaClaudeTagBundleDomainBlock))
     *
     * @throws \UnhandledMatchError
     */
    public static function with(
        Type|string $type
    ): BetaClaudeTagBundleDomainAllow|BetaClaudeTagBundleDomainBlock {
        return match ($type) {
            Type::ALLOW, 'allow' => BetaClaudeTagBundleDomainAllow::with(),
            Type::BLOCK, 'block' => BetaClaudeTagBundleDomainBlock::with(),
            default => throw new \UnhandledMatchError(
                sprintf('Unhandled match case %s', var_export($type, true))
            ),
        };
    }
}
