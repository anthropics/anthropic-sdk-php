<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Confirms that a credential was deleted.
 *
 * @phpstan-type BetaClaudeTagDeletedBundleCredentialShape = array{
 *   bundleCredentialID: string, type: 'bundle_credential_deleted'
 * }
 */
final class BetaClaudeTagDeletedBundleCredential implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagDeletedBundleCredentialShape> */
    use SdkModel;

    /** @var 'bundle_credential_deleted' $type */
    #[Required(type: new ConstantOf('bundle_credential_deleted'))]
    public string $type = 'bundle_credential_deleted';

    /**
     * The identifier the credential had.
     */
    #[Required('bundle_credential_id')]
    public string $bundleCredentialID;

    /**
     * `new BetaClaudeTagDeletedBundleCredential()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaClaudeTagDeletedBundleCredential::with(bundleCredentialID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaClaudeTagDeletedBundleCredential())->withBundleCredentialID(...)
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
    public static function with(string $bundleCredentialID): self
    {
        $self = new self;

        $self['bundleCredentialID'] = $bundleCredentialID;

        return $self;
    }

    /**
     * The identifier the credential had.
     */
    public function withBundleCredentialID(string $bundleCredentialID): self
    {
        $self = clone $this;
        $self['bundleCredentialID'] = $bundleCredentialID;

        return $self;
    }

    /**
     * @param 'bundle_credential_deleted' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
