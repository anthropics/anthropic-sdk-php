<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A secret a Bundle holds for an outside service. Claude Tag adds it to the requests that a session sends to that service, and does not give it to the session.
 *
 * @phpstan-import-type BetaClaudeTagBundleCredentialAuthShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialAuth
 * @phpstan-import-type BetaClaudeTagBundleCredentialAuthVariants from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialAuth
 *
 * @phpstan-type BetaClaudeTagBundleCredentialShape = array{
 *   id: string,
 *   allowedHosts: list<string>,
 *   auth: BetaClaudeTagBundleCredentialAuthShape,
 *   bundleID: string,
 *   createdAt: \DateTimeInterface,
 *   displayName: string,
 *   lastUsedAt: \DateTimeInterface|null,
 *   pathPrefixes: list<string>|null,
 *   readOnly: bool,
 *   type: 'bundle_credential',
 *   updatedAt: \DateTimeInterface,
 * }
 */
final class BetaClaudeTagBundleCredential implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleCredentialShape> */
    use SdkModel;

    /** @var 'bundle_credential' $type */
    #[Required(type: new ConstantOf('bundle_credential'))]
    public string $type = 'bundle_credential';

    /**
     * The credential's identifier. Starts with `apc_`.
     */
    #[Required]
    public string $id;

    /**
     * The hosts the credential is sent to. An entry is a hostname, or `*.` followed by a domain, which covers the hosts under that domain and not the domain itself. Never empty.
     *
     * @var list<string> $allowedHosts
     */
    #[Required('allowed_hosts', list: 'string')]
    public array $allowedHosts;

    /**
     * How the credential authenticates.
     *
     * @var BetaClaudeTagBundleCredentialAuthVariants $auth
     */
    #[Required(union: BetaClaudeTagBundleCredentialAuth::class)]
    public BetaClaudeTagBundleCredentialBearerAuth|BetaClaudeTagBundleCredentialBasicAuth|BetaClaudeTagBundleCredentialAnthropicOIDCAuth|BetaClaudeTagBundleCredentialAWSSigV4Auth|BetaClaudeTagBundleCredentialBodyParamAuth|BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuth|BetaClaudeTagBundleCredentialMCPOAuthAuth|BetaClaudeTagBundleCredentialOAuth2AuthorizationCodeAuth|BetaClaudeTagBundleCredentialOAuth2ClientCredentialsAuth|BetaClaudeTagBundleCredentialOAuth2JWTBearerAuth|BetaClaudeTagBundleCredentialGCPIAPAuth $auth;

    /**
     * The Bundle's identifier. Starts with `capp_`.
     */
    #[Required('bundle_id')]
    public string $bundleID;

    /**
     * Time the credential was created.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * The credential's name. Always set.
     */
    #[Required('display_name')]
    public string $displayName;

    /**
     * Time the credential was last sent. Null when it never was. It can trail the last use.
     */
    #[Required('last_used_at')]
    public ?\DateTimeInterface $lastUsedAt;

    /**
     * The starts of the paths the credential is sent to. Empty when every path is allowed. Null when `read_only` is true.
     *
     * @var list<string>|null $pathPrefixes
     */
    #[Required('path_prefixes', list: 'string')]
    public ?array $pathPrefixes;

    /**
     * True when this API cannot update or delete the credential. A person changes it in claude.ai.
     */
    #[Required('read_only')]
    public bool $readOnly;

    /**
     * Time of the last change to the credential.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * `new BetaClaudeTagBundleCredential()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaClaudeTagBundleCredential::with(
     *   id: ...,
     *   allowedHosts: ...,
     *   auth: ...,
     *   bundleID: ...,
     *   createdAt: ...,
     *   displayName: ...,
     *   lastUsedAt: ...,
     *   pathPrefixes: ...,
     *   readOnly: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaClaudeTagBundleCredential())
     *   ->withID(...)
     *   ->withAllowedHosts(...)
     *   ->withAuth(...)
     *   ->withBundleID(...)
     *   ->withCreatedAt(...)
     *   ->withDisplayName(...)
     *   ->withLastUsedAt(...)
     *   ->withPathPrefixes(...)
     *   ->withReadOnly(...)
     *   ->withUpdatedAt(...)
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
     * @param list<string> $allowedHosts
     * @param BetaClaudeTagBundleCredentialAuthShape $auth
     * @param list<string>|null $pathPrefixes
     */
    public static function with(
        string $id,
        array $allowedHosts,
        BetaClaudeTagBundleCredentialBearerAuth|array|BetaClaudeTagBundleCredentialBasicAuth|BetaClaudeTagBundleCredentialAnthropicOIDCAuth|BetaClaudeTagBundleCredentialAWSSigV4Auth|BetaClaudeTagBundleCredentialBodyParamAuth|BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuth|BetaClaudeTagBundleCredentialMCPOAuthAuth|BetaClaudeTagBundleCredentialOAuth2AuthorizationCodeAuth|BetaClaudeTagBundleCredentialOAuth2ClientCredentialsAuth|BetaClaudeTagBundleCredentialOAuth2JWTBearerAuth|BetaClaudeTagBundleCredentialGCPIAPAuth $auth,
        string $bundleID,
        \DateTimeInterface $createdAt,
        string $displayName,
        ?\DateTimeInterface $lastUsedAt,
        ?array $pathPrefixes,
        bool $readOnly,
        \DateTimeInterface $updatedAt,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['allowedHosts'] = $allowedHosts;
        $self['auth'] = $auth;
        $self['bundleID'] = $bundleID;
        $self['createdAt'] = $createdAt;
        $self['displayName'] = $displayName;
        $self['lastUsedAt'] = $lastUsedAt;
        $self['pathPrefixes'] = $pathPrefixes;
        $self['readOnly'] = $readOnly;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * The credential's identifier. Starts with `apc_`.
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * The hosts the credential is sent to. An entry is a hostname, or `*.` followed by a domain, which covers the hosts under that domain and not the domain itself. Never empty.
     *
     * @param list<string> $allowedHosts
     */
    public function withAllowedHosts(array $allowedHosts): self
    {
        $self = clone $this;
        $self['allowedHosts'] = $allowedHosts;

        return $self;
    }

    /**
     * How the credential authenticates.
     *
     * @param BetaClaudeTagBundleCredentialAuthShape $auth
     */
    public function withAuth(
        BetaClaudeTagBundleCredentialBearerAuth|array|BetaClaudeTagBundleCredentialBasicAuth|BetaClaudeTagBundleCredentialAnthropicOIDCAuth|BetaClaudeTagBundleCredentialAWSSigV4Auth|BetaClaudeTagBundleCredentialBodyParamAuth|BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuth|BetaClaudeTagBundleCredentialMCPOAuthAuth|BetaClaudeTagBundleCredentialOAuth2AuthorizationCodeAuth|BetaClaudeTagBundleCredentialOAuth2ClientCredentialsAuth|BetaClaudeTagBundleCredentialOAuth2JWTBearerAuth|BetaClaudeTagBundleCredentialGCPIAPAuth $auth,
    ): self {
        $self = clone $this;
        $self['auth'] = $auth;

        return $self;
    }

    /**
     * The Bundle's identifier. Starts with `capp_`.
     */
    public function withBundleID(string $bundleID): self
    {
        $self = clone $this;
        $self['bundleID'] = $bundleID;

        return $self;
    }

    /**
     * Time the credential was created.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * The credential's name. Always set.
     */
    public function withDisplayName(string $displayName): self
    {
        $self = clone $this;
        $self['displayName'] = $displayName;

        return $self;
    }

    /**
     * Time the credential was last sent. Null when it never was. It can trail the last use.
     */
    public function withLastUsedAt(?\DateTimeInterface $lastUsedAt): self
    {
        $self = clone $this;
        $self['lastUsedAt'] = $lastUsedAt;

        return $self;
    }

    /**
     * The starts of the paths the credential is sent to. Empty when every path is allowed. Null when `read_only` is true.
     *
     * @param list<string>|null $pathPrefixes
     */
    public function withPathPrefixes(?array $pathPrefixes): self
    {
        $self = clone $this;
        $self['pathPrefixes'] = $pathPrefixes;

        return $self;
    }

    /**
     * True when this API cannot update or delete the credential. A person changes it in claude.ai.
     */
    public function withReadOnly(bool $readOnly): self
    {
        $self = clone $this;
        $self['readOnly'] = $readOnly;

        return $self;
    }

    /**
     * @param 'bundle_credential' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * Time of the last change to the credential.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
