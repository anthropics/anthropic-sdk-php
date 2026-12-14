<?php

declare(strict_types=1);

namespace Anthropic\Organization\SpendLimits\SpendLimitAutoRaiseRevertsTo;

enum Type: string
{
    case AMOUNT = 'amount';

    case INHERITED = 'inherited';
}
