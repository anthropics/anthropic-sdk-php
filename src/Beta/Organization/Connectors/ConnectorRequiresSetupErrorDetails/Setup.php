<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors\ConnectorRequiresSetupErrorDetails;

/**
 * The input the connector needs: `url_choice`, a choice of URL; `organization_url`, an organization-specific URL; `oauth_client`, the organization's own OAuth client; `install_settings`, a choice of sign-in method or other install settings; `publisher_confirmation`, an owner's confirmation of its unverified publisher; `owner_account`, a signed-in owner's account. Values may be added, and any value means that an owner must enable the connector in claude.ai.
 */
enum Setup: string
{
    case INSTALL_SETTINGS = 'install_settings';

    case OAUTH_CLIENT = 'oauth_client';

    case ORGANIZATION_URL = 'organization_url';

    case OWNER_ACCOUNT = 'owner_account';

    case PUBLISHER_CONFIRMATION = 'publisher_confirmation';

    case URL_CHOICE = 'url_choice';
}
