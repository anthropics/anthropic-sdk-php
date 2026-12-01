<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Analytics;

enum AnalyticsSessionProjectStatus: string
{
    case ACTIVE = 'active';

    case ARCHIVED = 'archived';
}
