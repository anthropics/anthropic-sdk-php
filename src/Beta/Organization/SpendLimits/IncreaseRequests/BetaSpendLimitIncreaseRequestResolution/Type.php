<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\SpendLimits\IncreaseRequests\BetaSpendLimitIncreaseRequestResolution;

enum Type: string
{
    case DECISION = 'decision';

    case AUTO_APPROVAL = 'auto_approval';
}
