<?php

declare(strict_types=1);

namespace Anthropic\Beta\Messages\BetaResumptionParam;

enum Type: string
{
    case ENABLED = 'enabled';

    case DISABLED = 'disabled';
}
