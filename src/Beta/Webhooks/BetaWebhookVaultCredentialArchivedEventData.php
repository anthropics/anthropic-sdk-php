<?php

declare(strict_types=1);

namespace Anthropic\Beta\Webhooks;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * @phpstan-type BetaWebhookVaultCredentialArchivedEventDataShape = array{
 *   id: string,
 *   organizationID: string,
 *   type: 'vault_credential.archived',
 *   vaultID: string,
 *   workspaceID: string,
 * }
 */
final class BetaWebhookVaultCredentialArchivedEventData implements BaseModel
{
    /** @use SdkModel<BetaWebhookVaultCredentialArchivedEventDataShape> */
    use SdkModel;

    /** @var 'vault_credential.archived' $type */
    #[Required(type: new ConstantOf('vault_credential.archived'))]
    public string $type = 'vault_credential.archived';

    /**
     * ID of the vault credential that triggered the event.
     */
    #[Required]
    public string $id;

    #[Required('organization_id')]
    public string $organizationID;

    /**
     * ID of the vault that owns this credential.
     */
    #[Required('vault_id')]
    public string $vaultID;

    #[Required('workspace_id')]
    public string $workspaceID;

    /**
     * `new BetaWebhookVaultCredentialArchivedEventData()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaWebhookVaultCredentialArchivedEventData::with(
     *   id: ...,
     *   organizationID: ...,
     *   vaultID: ...,
     *   workspaceID: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaWebhookVaultCredentialArchivedEventData())
     *   ->withID(...)
     *   ->withOrganizationID(...)
     *   ->withVaultID(...)
     *   ->withWorkspaceID(...)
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
     */
    public static function with(
        string $id,
        string $organizationID,
        string $vaultID,
        string $workspaceID,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['organizationID'] = $organizationID;
        $self['vaultID'] = $vaultID;
        $self['workspaceID'] = $workspaceID;

        return $self;
    }

    /**
     * ID of the vault credential that triggered the event.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    public function withOrganizationID(string $organizationID): self
    {
        $self = clone $this;
        $self['organizationID'] = $organizationID;

        return $self;
    }

    /**
     * @param 'vault_credential.archived' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * ID of the vault that owns this credential.
     */
    public function withVaultID(string $vaultID): self
    {
        $self = clone $this;
        $self['vaultID'] = $vaultID;

        return $self;
    }

    public function withWorkspaceID(string $workspaceID): self
    {
        $self = clone $this;
        $self['workspaceID'] = $workspaceID;

        return $self;
    }
}
