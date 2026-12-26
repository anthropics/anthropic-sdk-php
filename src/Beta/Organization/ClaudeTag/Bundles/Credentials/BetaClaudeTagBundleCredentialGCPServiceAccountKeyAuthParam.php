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
 * Send an access token that Claude Tag gets with a Google Cloud service-account key.
 *
 * @phpstan-type BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthParamShape = array{
 *   key: string,
 *   scope: string,
 *   type: 'gcp_service_account_key',
 *   subject?: string|null,
 * }
 */
final class BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthParam implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthParamShape> */
    use SdkModel;

    /** @var 'gcp_service_account_key' $type */
    #[Required(type: new ConstantOf('gcp_service_account_key'))]
    public string $type = 'gcp_service_account_key';

    /**
     * The JSON key file of a Google Cloud service account. Never returned.
     */
    #[Required]
    #[Sensitive]
    public string $key;

    /**
     * One or more OAuth scopes, separated by spaces.
     */
    #[Required]
    public string $scope;

    /**
     * The email address of the Google Workspace user to act as. Null acts as the service account.
     */
    #[Optional(nullable: true)]
    public ?string $subject;

    /**
     * `new BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthParam()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthParam::with(
     *   key: ...,
     *   scope: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthParam())
     *   ->withKey(...)
     *   ->withScope(...)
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
        string $key,
        string $scope,
        ?string $subject = null,
    ): self {
        $self = new self;

        $self['key'] = $key;
        $self['scope'] = $scope;

        null !== $subject && $self['subject'] = $subject;

        return $self;
    }

    /**
     * The JSON key file of a Google Cloud service account. Never returned.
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
     * @param 'gcp_service_account_key' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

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
