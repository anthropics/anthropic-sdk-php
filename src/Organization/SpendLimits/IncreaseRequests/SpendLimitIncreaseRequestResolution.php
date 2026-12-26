<?php

declare(strict_types=1);

namespace Anthropic\Organization\SpendLimits\IncreaseRequests;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * How the request was resolved: `auto_approval` when it was approved automatically under the organization's auto-approval setting, and `decision` for every other resolution (an approve or deny call to this API, an admin's action in claude.ai, or an action by Anthropic).
 *
 * @phpstan-import-type SpendLimitIncreaseRequestDecisionResolutionShape from \Anthropic\Organization\SpendLimits\IncreaseRequests\SpendLimitIncreaseRequestDecisionResolution
 * @phpstan-import-type SpendLimitIncreaseRequestAutoApprovalResolutionShape from \Anthropic\Organization\SpendLimits\IncreaseRequests\SpendLimitIncreaseRequestAutoApprovalResolution
 *
 * @phpstan-type SpendLimitIncreaseRequestResolutionVariants = SpendLimitIncreaseRequestDecisionResolution|SpendLimitIncreaseRequestAutoApprovalResolution
 * @phpstan-type SpendLimitIncreaseRequestResolutionShape = SpendLimitIncreaseRequestResolutionVariants|SpendLimitIncreaseRequestDecisionResolutionShape|SpendLimitIncreaseRequestAutoApprovalResolutionShape
 */
final class SpendLimitIncreaseRequestResolution implements ConverterSource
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
            'decision' => SpendLimitIncreaseRequestDecisionResolution::class,
            'auto_approval' => SpendLimitIncreaseRequestAutoApprovalResolution::class,
        ];
    }
}
