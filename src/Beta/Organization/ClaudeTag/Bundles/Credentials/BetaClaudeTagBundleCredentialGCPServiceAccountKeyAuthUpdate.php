<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials;

use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Attributes\Sensitive;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Send an access token that Claude Tag gets with a Google Cloud service-account key. A field left out is unchanged.
 *
 * @phpstan-type BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthUpdateShape = array{
 *   type: 'gcp_service_account_key',
 *   key?: string|null,
 *   scope?: string|null,
 *   subject?: string|null,
 * }
 */
final class BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthUpdate implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthUpdateShape> */
    use SdkModel;

    /** @var 'gcp_service_account_key' $type */
    #[Required(type: new ConstantOf('gcp_service_account_key'))]
    public string $type = 'gcp_service_account_key';

    /**
     * The JSON key file of a Google Cloud service account. Required when the update changes another field of `auth` or lets the credential match requests that it did not match before. Never returned.
     */
    #[Optional]
    #[Sensitive]
    public ?string $key;

    /**
     * One or more OAuth scopes, separated by spaces.
     */
    #[Optional]
    public ?string $scope;

    /**
     * The email address of the Google Workspace user to act as. Null acts as the service account.
     */
    #[Optional(nullable: true)]
    public ?string $subject;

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
        ?string $key = null,
        ?string $scope = null,
        ?string $subject = null,
    ): self {
        $self = new self;

        null !== $key && $self['key'] = $key;
        null !== $scope && $self['scope'] = $scope;
        null !== $subject && $self['subject'] = $subject;

        return $self;
    }

    /**
     * @param 'gcp_service_account_key' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * The JSON key file of a Google Cloud service account. Required when the update changes another field of `auth` or lets the credential match requests that it did not match before. Never returned.
     */
    public function withKey(string $key): self
    {
        $self = clone $this;
        $self['key'] = $key;

        return $self;
    }

    /**
     * One or more OAuth scopes, separated by spaces.
     */
    public function withScope(string $scope): self
    {
        $self = clone $this;
        $self['scope'] = $scope;

        return $self;
    }

    /**
     * The email address of the Google Workspace user to act as. Null acts as the service account.
     */
    public function withSubject(?string $subject): self
    {
        $self = clone $this;
        $self['subject'] = $subject;

        return $self;
    }
}
