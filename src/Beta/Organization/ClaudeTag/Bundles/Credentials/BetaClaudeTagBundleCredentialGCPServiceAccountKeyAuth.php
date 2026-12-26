<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * An access token that Claude Tag gets with a Google Cloud service-account key.
 *
 * @phpstan-type BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthShape = array{
 *   scope: string, subject: string|null, type: 'gcp_service_account_key'
 * }
 */
final class BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuth implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthShape> */
    use SdkModel;

    /** @var 'gcp_service_account_key' $type */
    #[Required(type: new ConstantOf('gcp_service_account_key'))]
    public string $type = 'gcp_service_account_key';

    /**
     * The scope of its access tokens.
     */
    #[Required]
    public string $scope;

    /**
     * The email address of the Google Workspace user it acts as. Null when it acts as the service account.
     */
    #[Required]
    public ?string $subject;

    /**
     * `new BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuth()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuth::with(
     *   scope: ...,
     *   subject: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuth())
     *   ->withScope(...)
     *   ->withSubject(...)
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
    public static function with(string $scope, ?string $subject): self
    {
        $self = new self;

        $self['scope'] = $scope;
        $self['subject'] = $subject;

        return $self;
    }

    /**
     * The scope of its access tokens.
     */
    public function withScope(string $scope): self
    {
        $self = clone $this;
        $self['scope'] = $scope;

        return $self;
    }

    /**
     * The email address of the Google Workspace user it acts as. Null when it acts as the service account.
     */
    public function withSubject(?string $subject): self
    {
        $self = clone $this;
        $self['subject'] = $subject;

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
}
