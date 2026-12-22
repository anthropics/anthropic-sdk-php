<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials;

use Anthropic\Beta\AnthropicBeta;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Concerns\SdkParams;
use Anthropic\Core\Contracts\BaseModel;

/**
 * Change a credential of a Bundle. It keeps its identifier. If any field is refused, no field is stored. A field left out is unchanged. You must include the secret if the update lets the credential match requests that it did not match before or changes a setting in `auth`. A credential whose `read_only` is true is changed in claude.ai.
 *
 * @see Anthropic\Services\Beta\Organization\ClaudeTag\Bundles\CredentialsService::update()
 *
 * @phpstan-import-type BetaClaudeTagBundleCredentialAuthUpdateShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialAuthUpdate
 * @phpstan-import-type BetaClaudeTagBundleCredentialAuthUpdateVariants from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialAuthUpdate
 *
 * @phpstan-type CredentialUpdateParamsShape = array{
 *   bundleID: string,
 *   allowedHosts?: list<string>|null,
 *   auth?: BetaClaudeTagBundleCredentialAuthUpdateShape|null,
 *   displayName?: string|null,
 *   pathPrefixes?: list<string>|null,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class CredentialUpdateParams implements BaseModel
{
    /** @use SdkModel<CredentialUpdateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The Bundle's identifier, starting with `capp_`.
     */
    #[Required]
    public string $bundleID;

    /**
     * The hosts to send the credential to, as the whole list. 1 to 100 entries. An entry is a hostname, or `*.` followed by a domain.
     *
     * @var list<string>|null $allowedHosts
     */
    #[Optional('allowed_hosts', list: 'string')]
    public ?array $allowedHosts;

    /**
     * How the credential authenticates. Its `type` must match the credential's. For `bearer` and `basic`, it replaces the whole object. For `gcp_service_account_key` and `oauth2_jwt_bearer`, a field left out is unchanged.
     *
     * @var BetaClaudeTagBundleCredentialAuthUpdateVariants|null $auth
     */
    #[Optional(union: BetaClaudeTagBundleCredentialAuthUpdate::class)]
    public BetaClaudeTagBundleCredentialBearerAuthParam|BetaClaudeTagBundleCredentialBasicAuthParam|BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthUpdate|BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthUpdate|null $auth;

    /**
     * A single-line name, up to 255 characters.
     */
    #[Optional('display_name')]
    public ?string $displayName;

    /**
     * The starts of the paths to send the credential to, as the whole list. Up to 8 entries of up to 128 bytes, each starting with `/`. Null or an empty list allows every path.
     *
     * @var list<string>|null $pathPrefixes
     */
    #[Optional('path_prefixes', list: 'string', nullable: true)]
    public ?array $pathPrefixes;

    /**
     * This endpoint is in beta: requests must send `experimental-claude-tag-2026-10-21` in this header.
     *
     * @var list<string|value-of<AnthropicBeta>>|null $betas
     */
    #[Optional(list: AnthropicBeta::class)]
    public ?array $betas;

    /**
     * `new CredentialUpdateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CredentialUpdateParams::with(bundleID: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CredentialUpdateParams())->withBundleID(...)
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
     * @param list<string>|null $allowedHosts
     * @param BetaClaudeTagBundleCredentialAuthUpdateShape|null $auth
     * @param list<string>|null $pathPrefixes
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(
        string $bundleID,
        ?array $allowedHosts = null,
        BetaClaudeTagBundleCredentialBearerAuthParam|array|BetaClaudeTagBundleCredentialBasicAuthParam|BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthUpdate|BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthUpdate|null $auth = null,
        ?string $displayName = null,
        ?array $pathPrefixes = null,
        ?array $betas = null,
    ): self {
        $self = new self;

        $self['bundleID'] = $bundleID;

        null !== $allowedHosts && $self['allowedHosts'] = $allowedHosts;
        null !== $auth && $self['auth'] = $auth;
        null !== $displayName && $self['displayName'] = $displayName;
        null !== $pathPrefixes && $self['pathPrefixes'] = $pathPrefixes;
        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * The Bundle's identifier, starting with `capp_`.
     */
    public function withBundleID(string $bundleID): self
    {
        $self = clone $this;
        $self['bundleID'] = $bundleID;

        return $self;
    }

    /**
     * The hosts to send the credential to, as the whole list. 1 to 100 entries. An entry is a hostname, or `*.` followed by a domain.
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
     * How the credential authenticates. Its `type` must match the credential's. For `bearer` and `basic`, it replaces the whole object. For `gcp_service_account_key` and `oauth2_jwt_bearer`, a field left out is unchanged.
     *
     * @param BetaClaudeTagBundleCredentialAuthUpdateShape $auth
     */
    public function withAuth(
        BetaClaudeTagBundleCredentialBearerAuthParam|array|BetaClaudeTagBundleCredentialBasicAuthParam|BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthUpdate|BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthUpdate $auth,
    ): self {
        $self = clone $this;
        $self['auth'] = $auth;

        return $self;
    }

    /**
     * A single-line name, up to 255 characters.
     */
    public function withDisplayName(string $displayName): self
    {
        $self = clone $this;
        $self['displayName'] = $displayName;

        return $self;
    }

    /**
     * The starts of the paths to send the credential to, as the whole list. Up to 8 entries of up to 128 bytes, each starting with `/`. Null or an empty list allows every path.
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
     * This endpoint is in beta: requests must send `experimental-claude-tag-2026-10-21` in this header.
     *
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>> $betas
     */
    public function withBetas(array $betas): self
    {
        $self = clone $this;
        $self['betas'] = $betas;

        return $self;
    }
}
