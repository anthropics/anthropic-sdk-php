<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Connectors;

use Anthropic\Beta\Organization\Connectors\ConnectorRequiresSetupErrorDetails\Setup;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Enabling the connector needs input that only claude.ai's settings can take, so it cannot be enabled through this API. An owner who enables it in claude.ai approves the Connector Request.
 *
 * @phpstan-type ConnectorRequiresSetupErrorDetailsShape = array{
 *   errorCode: 'connector_requires_setup', setup: Setup|value-of<Setup>
 * }
 */
final class ConnectorRequiresSetupErrorDetails implements BaseModel
{
    /** @use SdkModel<ConnectorRequiresSetupErrorDetailsShape> */
    use SdkModel;

    /** @var 'connector_requires_setup' $errorCode */
    #[Required('error_code', type: new ConstantOf('connector_requires_setup'))]
    public string $errorCode = 'connector_requires_setup';

    /**
     * The input the connector needs: `url_choice`, a choice of URL; `organization_url`, an organization-specific URL; `oauth_client`, the organization's own OAuth client; `install_settings`, a choice of sign-in method or other install settings; `publisher_confirmation`, an owner's confirmation of its unverified publisher; `owner_account`, a signed-in owner's account. Values may be added, and any value means that an owner must enable the connector in claude.ai.
     *
     * @var value-of<Setup> $setup
     */
    #[Required(enum: Setup::class)]
    public string $setup;

    /**
     * `new ConnectorRequiresSetupErrorDetails()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ConnectorRequiresSetupErrorDetails::with(setup: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ConnectorRequiresSetupErrorDetails())->withSetup(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     *
     * @param Setup|value-of<Setup> $setup
     */
    public static function with(Setup|string $setup): self
    {
        $self = new self;

        $self['setup'] = $setup;

        return $self;
    }

    /**
     * @param 'connector_requires_setup' $errorCode
     */
    public function withErrorCode(string $errorCode): self
    {
        $self = clone $this;
        $self['errorCode'] = $errorCode;

        return $self;
    }

    /**
     * The input the connector needs: `url_choice`, a choice of URL; `organization_url`, an organization-specific URL; `oauth_client`, the organization's own OAuth client; `install_settings`, a choice of sign-in method or other install settings; `publisher_confirmation`, an owner's confirmation of its unverified publisher; `owner_account`, a signed-in owner's account. Values may be added, and any value means that an owner must enable the connector in claude.ai.
     *
     * @param Setup|value-of<Setup> $setup
     */
    public function withSetup(Setup|string $setup): self
    {
        $self = clone $this;
        $self['setup'] = $setup;

        return $self;
    }
}
