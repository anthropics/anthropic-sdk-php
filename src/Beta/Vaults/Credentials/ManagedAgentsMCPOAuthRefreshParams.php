<?php

declare(strict_types=1);

namespace Anthropic\Beta\Vaults\Credentials;

use Anthropic\Beta\Vaults\Credentials\ManagedAgentsMCPOAuthRefreshParams\TokenEndpointAuth;
use Anthropic\Core\Attributes\Optional;
use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Attributes\Sensitive;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;

/**
 * OAuth refresh token parameters for creating a credential with refresh support.
 *
 * @phpstan-import-type TokenEndpointAuthShape from \Anthropic\Beta\Vaults\Credentials\ManagedAgentsMCPOAuthRefreshParams\TokenEndpointAuth
 * @phpstan-import-type TokenEndpointAuthVariants from \Anthropic\Beta\Vaults\Credentials\ManagedAgentsMCPOAuthRefreshParams\TokenEndpointAuth
 *
 * @phpstan-type ManagedAgentsMCPOAuthRefreshParamsShape = array{
 *   clientID: string,
 *   refreshToken: string,
 *   tokenEndpoint: string,
 *   tokenEndpointAuth: TokenEndpointAuthShape,
 *   resource?: string|null,
 *   scope?: string|null,
 * }
 */
final class ManagedAgentsMCPOAuthRefreshParams implements BaseModel
{
    /** @use SdkModel<ManagedAgentsMCPOAuthRefreshParamsShape> */
    use SdkModel;

    /**
     * The OAuth client ID to use when refreshing the access token. It can't be changed after the credential is created.
     */
    #[Required('client_id')]
    public string $clientID;

    /**
     * The OAuth refresh token that the API uses to get a new access token when the current one expires.
     */
    #[Required('refresh_token')]
    #[Sensitive]
    public string $refreshToken;

    /**
     * Token endpoint URL used to refresh the access token.
     */
    #[Required('token_endpoint')]
    #[Sensitive]
    public string $tokenEndpoint;

    /** @var TokenEndpointAuthVariants $tokenEndpointAuth */
    #[Required('token_endpoint_auth', union: TokenEndpointAuth::class)]
    public ManagedAgentsTokenEndpointAuthNoneParam|ManagedAgentsTokenEndpointAuthBasicParam|ManagedAgentsTokenEndpointAuthPostParam $tokenEndpointAuth;

    /**
     * OAuth resource indicator.
     */
    #[Optional(nullable: true)]
    public ?string $resource;

    /**
     * OAuth scope for the refresh request.
     */
    #[Optional(nullable: true)]
    public ?string $scope;

    /**
     * `new ManagedAgentsMCPOAuthRefreshParams()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * ManagedAgentsMCPOAuthRefreshParams::with(
     *   clientID: ...,
     *   refreshToken: ...,
     *   tokenEndpoint: ...,
     *   tokenEndpointAuth: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new ManagedAgentsMCPOAuthRefreshParams())
     *   ->withClientID(...)
     *   ->withRefreshToken(...)
     *   ->withTokenEndpoint(...)
     *   ->withTokenEndpointAuth(...)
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
     * @param TokenEndpointAuthShape $tokenEndpointAuth
     */
    public static function with(
        string $clientID,
        string $refreshToken,
        string $tokenEndpoint,
        ManagedAgentsTokenEndpointAuthNoneParam|array|ManagedAgentsTokenEndpointAuthBasicParam|ManagedAgentsTokenEndpointAuthPostParam $tokenEndpointAuth,
        ?string $resource = null,
        ?string $scope = null,
    ): self {
        $self = new self;

        $self['clientID'] = $clientID;
        $self['refreshToken'] = $refreshToken;
        $self['tokenEndpoint'] = $tokenEndpoint;
        $self['tokenEndpointAuth'] = $tokenEndpointAuth;

        null !== $resource && $self['resource'] = $resource;
        null !== $scope && $self['scope'] = $scope;

        return $self;
    }

    /**
     * The OAuth client ID to use when refreshing the access token. It can't be changed after the credential is created.
     */
    public function withClientID(string $clientID): self
    {
        $self = clone $this;
        $self['clientID'] = $clientID;

        return $self;
    }

    /**
     * The OAuth refresh token that the API uses to get a new access token when the current one expires.
     */
    public function withRefreshToken(string $refreshToken): self
    {
        $self = clone $this;
        $self['refreshToken'] = $refreshToken;

        return $self;
    }

    /**
     * Token endpoint URL used to refresh the access token.
     */
    public function withTokenEndpoint(string $tokenEndpoint): self
    {
        $self = clone $this;
        $self['tokenEndpoint'] = $tokenEndpoint;

        return $self;
    }

    /**
     * @param TokenEndpointAuthShape $tokenEndpointAuth
     */
    public function withTokenEndpointAuth(
        ManagedAgentsTokenEndpointAuthNoneParam|array|ManagedAgentsTokenEndpointAuthBasicParam|ManagedAgentsTokenEndpointAuthPostParam $tokenEndpointAuth,
    ): self {
        $self = clone $this;
        $self['tokenEndpointAuth'] = $tokenEndpointAuth;

        return $self;
    }

    /**
     * OAuth resource indicator.
     */
    public function withResource(?string $resource): self
    {
        $self = clone $this;
        $self['resource'] = $resource;

        return $self;
    }

    /**
     * OAuth scope for the refresh request.
     */
    public function withScope(?string $scope): self
    {
        $self = clone $this;
        $self['scope'] = $scope;

        return $self;
    }
}
