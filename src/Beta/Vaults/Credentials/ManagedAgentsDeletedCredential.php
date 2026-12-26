<?php

declare(strict_types=1);

namespace Anthropic\Beta\Vaults\Credentials;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Confirmation of a deleted credential.
 *
 * @phpstan-type ManagedAgentsDeletedCredentialShape = array{
 *   id: string, type: 'vault_credential_deleted', vaultCredentialID: string
 * }
 */
final class ManagedAgentsDeletedCredential implements BaseModel
{
    /** @use SdkModel<ManagedAgentsDeletedCredentialShape> */
    use SdkModel;

    /** @var 'vault_credential_deleted' $type */
    #[Required(type: new ConstantOf('vault_credential_deleted'))]
    public string $type = 'vault_credential_deleted';

    /**
     * @deprecated Use `vault_credential_id` instead; `id` always has the same value.
     *
     * The unique ID of the deleted credential (`vcrd_...`).
     */
    #[Required]
    public string $id;

    /**
     * The unique ID of the deleted credential (`vcrd_...`).
     */
    #[Required('vault_credential_id')]
    public string $vaultCredentialID;

    /**
     * `new ManagedAgentsDeletedCredential()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsDeletedCredential::with(id: ..., vaultCredentialID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsDeletedCredential())->withID(...)->withVaultCredentialID(...)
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
    public static function with(string $id, string $vaultCredentialID): self
    {
        $self = new self;

        $self['id'] = $id;
        $self['vaultCredentialID'] = $vaultCredentialID;

        return $self;
    }

    /**
     * The unique ID of the deleted credential (`vcrd_...`).
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * @param 'vault_credential_deleted' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * The unique ID of the deleted credential (`vcrd_...`).
     */
    public function withVaultCredentialID(string $vaultCredentialID): self
    {
        $self = clone $this;
        $self['vaultCredentialID'] = $vaultCredentialID;

        return $self;
    }
}
