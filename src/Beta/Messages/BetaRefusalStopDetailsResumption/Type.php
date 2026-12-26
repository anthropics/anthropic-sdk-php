<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages\BetaRefusalStopDetailsResumption;

enum Type: string
{
    case AVAILABLE_ON_OTHER_MODEL = 'available_on_other_model';

    case UNAVAILABLE = 'unavailable';
}
