<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\SpendLimits\SpendLimitAutoRaiseRevertsTo;

enum Type: string
{
    case AMOUNT = 'amount';

    case INHERITED = 'inherited';
}
