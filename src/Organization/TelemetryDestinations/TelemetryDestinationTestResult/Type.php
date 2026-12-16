<?php

declare(strict_types=1);

namespace Anthropic\Organization\TelemetryDestinations\TelemetryDestinationTestResult;

enum Type: string
{
    case SUCCESS = 'success';

    case FAILURE = 'failure';
}
