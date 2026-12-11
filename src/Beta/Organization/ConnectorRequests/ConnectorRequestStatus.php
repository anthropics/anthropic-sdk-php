<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ConnectorRequests;

enum ConnectorRequestStatus: string
{
    case APPROVED = 'approved';

    case DENIED = 'denied';

    case PENDING = 'pending';
}
