<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialAuthUpdate;

enum Type: string
{
    case BEARER = 'bearer';

    case BASIC = 'basic';

    case GCP_SERVICE_ACCOUNT_KEY = 'gcp_service_account_key';

    case OAUTH2_JWT_BEARER = 'oauth2_jwt_bearer';
}
