<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\SpendLimits\IncreaseRequests;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * How the request was resolved: `auto_approval` when it was approved automatically under the organization's auto-approval setting, and `decision` for every other resolution (an approve or deny call to this API, an admin's action in claude.ai, or an action by Anthropic).
 *
 * @phpstan-import-type BetaSpendLimitIncreaseRequestDecisionResolutionShape from \Anthropic\Beta\Organization\SpendLimits\IncreaseRequests\BetaSpendLimitIncreaseRequestDecisionResolution
 * @phpstan-import-type BetaSpendLimitIncreaseRequestAutoApprovalResolutionShape from \Anthropic\Beta\Organization\SpendLimits\IncreaseRequests\BetaSpendLimitIncreaseRequestAutoApprovalResolution
 *
 * @phpstan-type BetaSpendLimitIncreaseRequestResolutionVariants = BetaSpendLimitIncreaseRequestDecisionResolution|BetaSpendLimitIncreaseRequestAutoApprovalResolution
 * @phpstan-type BetaSpendLimitIncreaseRequestResolutionShape = BetaSpendLimitIncreaseRequestResolutionVariants|BetaSpendLimitIncreaseRequestDecisionResolutionShape|BetaSpendLimitIncreaseRequestAutoApprovalResolutionShape
 */
final class BetaSpendLimitIncreaseRequestResolution implements ConverterSource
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
            'decision' => BetaSpendLimitIncreaseRequestDecisionResolution::class,
            'auto_approval' => BetaSpendLimitIncreaseRequestAutoApprovalResolution::class,
        ];
    }
}
