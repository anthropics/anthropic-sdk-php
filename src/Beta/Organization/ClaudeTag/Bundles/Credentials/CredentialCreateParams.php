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
 * Add a credential to a Bundle. Sessions that use the Bundle can then reach the credential's hosts and paths with any HTTP method. Claude Tag adds the credential to those requests. In an Anthropic-hosted environment, this does not apply to Claude's fetch tool or to API requests and Git operations on GitHub. The secret is not tried against the service, and no response returns it. The request can be sent again after a timeout or a 5xx: it returns 409 if the credential was stored.
 *
 * @see Anthropic\Services\Beta\Organization\ClaudeTag\Bundles\CredentialsService::create()
 *
 * @phpstan-import-type BetaClaudeTagBundleCredentialAuthParamShape from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialAuthParam
 * @phpstan-import-type BetaClaudeTagBundleCredentialAuthParamVariants from \Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials\BetaClaudeTagBundleCredentialAuthParam
 *
 * @phpstan-type CredentialCreateParamsShape = array{
 *   allowedHosts: list<string>,
 *   auth: BetaClaudeTagBundleCredentialAuthParamShape,
 *   displayName: string,
 *   pathPrefixes?: list<string>|null,
 *   betas?: list<string|AnthropicBeta|value-of<AnthropicBeta>>|null,
 * }
 */
final class CredentialCreateParams implements BaseModel
{
    /** @use SdkModel<CredentialCreateParamsShape> */
    use SdkModel;
    use SdkParams;

    /**
     * The hosts to send the credential to. 1 to 100 entries. An entry is a hostname, or `*.` followed by a domain.
     *
     * @var list<string> $allowedHosts
     */
    #[Required('allowed_hosts', list: 'string')]
    public array $allowedHosts;

    /**
     * How the credential authenticates.
     *
     * @var BetaClaudeTagBundleCredentialAuthParamVariants $auth
     */
    #[Required(union: BetaClaudeTagBundleCredentialAuthParam::class)]
    public BetaClaudeTagBundleCredentialBearerAuthParam|BetaClaudeTagBundleCredentialBasicAuthParam|BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthParam|BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthParam $auth;

    /**
     * A single-line name, up to 255 characters.
     */
    #[Required('display_name')]
    public string $displayName;

    /**
     * The starts of the paths to send the credential to. Up to 8 entries of up to 128 bytes, each starting with `/`. Null or an empty list allows every path.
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
     * `new CredentialCreateParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * CredentialCreateParams::with(allowedHosts: ..., auth: ..., displayName: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new CredentialCreateParams())
     *   ->withAllowedHosts(...)
     *   ->withAuth(...)
     *   ->withDisplayName(...)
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
     * @param BetaClaudeTagBundleCredentialAuthParamShape $auth
     * @param list<string>|null $pathPrefixes
     * @param list<string|AnthropicBeta|value-of<AnthropicBeta>>|null $betas
     */
    public static function with(
        array $allowedHosts,
        BetaClaudeTagBundleCredentialBearerAuthParam|array|BetaClaudeTagBundleCredentialBasicAuthParam|BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthParam|BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthParam $auth,
        string $displayName,
        ?array $pathPrefixes = null,
        ?array $betas = null,
    ): self {
        $self = new self;

        $self['allowedHosts'] = $allowedHosts;
        $self['auth'] = $auth;
        $self['displayName'] = $displayName;

        null !== $pathPrefixes && $self['pathPrefixes'] = $pathPrefixes;
        null !== $betas && $self['betas'] = $betas;

        return $self;
    }

    /**
     * The hosts to send the credential to. 1 to 100 entries. An entry is a hostname, or `*.` followed by a domain.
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
     * @param BetaClaudeTagBundleCredentialAuthParamShape $auth
     */
    public function withAuth(
        BetaClaudeTagBundleCredentialBearerAuthParam|array|BetaClaudeTagBundleCredentialBasicAuthParam|BetaClaudeTagBundleCredentialGCPServiceAccountKeyAuthParam|BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthParam $auth,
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
     * The starts of the paths to send the credential to. Up to 8 entries of up to 128 bytes, each starting with `/`. Null or an empty list allows every path.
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
