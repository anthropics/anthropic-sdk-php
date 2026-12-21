<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialAuth;

enum Type: string
{
    case BEARER = 'bearer';

    case BASIC = 'basic';

    case ANTHROPIC_OIDC = 'anthropic_oidc';

    case AWS_SIGV4 = 'aws_sigv4';

    case BODY_PARAM = 'body_param';

    case GCP_SERVICE_ACCOUNT_KEY = 'gcp_service_account_key';

    case MCP_OAUTH = 'mcp_oauth';

    case OAUTH2_AUTHORIZATION_CODE = 'oauth2_authorization_code';

    case OAUTH2_CLIENT_CREDENTIALS = 'oauth2_client_credentials';

    case OAUTH2_JWT_BEARER = 'oauth2_jwt_bearer';

    case GCP_IAP = 'gcp_iap';
}
