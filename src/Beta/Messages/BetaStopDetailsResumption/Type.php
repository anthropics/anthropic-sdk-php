<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages\BetaStopDetailsResumption;

enum Type: string
{
    case AVAILABLE = 'available';

    case UNAVAILABLE = 'unavailable';
}
