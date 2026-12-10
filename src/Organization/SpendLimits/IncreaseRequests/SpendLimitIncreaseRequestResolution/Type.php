<?php

declare(strict_types=1);

namespace Anthropic\Organization\SpendLimits\IncreaseRequests\SpendLimitIncreaseRequestResolution;

enum Type: string
{
    case DECISION = 'decision';

    case AUTO_APPROVAL = 'auto_approval';
}
