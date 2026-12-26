<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Attributes\Sensitive;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * An access token that Claude Tag gets with a signed JWT (RFC 7523).
 *
 * @phpstan-type BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthShape = array{
 *   audience: string,
 *   issuer: string,
 *   jwtLifetimeSeconds: int,
 *   scope: string|null,
 *   subject: string|null,
 *   tokenEndpoint: string,
 *   type: 'oauth2_jwt_bearer',
 * }
 */
final class BetaClaudeTagBundleCredentialOAuth2JWTBearerAuth implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthShape> */
    use SdkModel;

    /** @var 'oauth2_jwt_bearer' $type */
    #[Required(type: new ConstantOf('oauth2_jwt_bearer'))]
    public string $type = 'oauth2_jwt_bearer';

    /**
     * The JWT's `aud` claim.
     */
    #[Required]
    public string $audience;

    /**
     * The JWT's `iss` claim.
     */
    #[Required]
    public string $issuer;

    /**
     * How many seconds each JWT is valid.
     */
    #[Required('jwt_lifetime_seconds')]
    public int $jwtLifetimeSeconds;

    /**
     * The JWT's `scope` claim. Null when it has none.
     */
    #[Required]
    public ?string $scope;

    /**
     * The JWT's `sub` claim. Null when it has none.
     */
    #[Required]
    public ?string $subject;

    /**
     * The URL that exchanges the JWT for an access token.
     */
    #[Required('token_endpoint')]
    #[Sensitive]
    public string $tokenEndpoint;

    /**
     * `new BetaClaudeTagBundleCredentialOAuth2JWTBearerAuth()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaClaudeTagBundleCredentialOAuth2JWTBearerAuth::with(
     *   audience: ...,
     *   issuer: ...,
     *   jwtLifetimeSeconds: ...,
     *   scope: ...,
     *   subject: ...,
     *   tokenEndpoint: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaClaudeTagBundleCredentialOAuth2JWTBearerAuth())
     *   ->withAudience(...)
     *   ->withIssuer(...)
     *   ->withJWTLifetimeSeconds(...)
     *   ->withScope(...)
     *   ->withSubject(...)
     *   ->withTokenEndpoint(...)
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
        string $audience,
        string $issuer,
        int $jwtLifetimeSeconds,
        ?string $scope,
        ?string $subject,
        string $tokenEndpoint,
    ): self {
        $self = new self;

        $self['audience'] = $audience;
        $self['issuer'] = $issuer;
        $self['jwtLifetimeSeconds'] = $jwtLifetimeSeconds;
        $self['scope'] = $scope;
        $self['subject'] = $subject;
        $self['tokenEndpoint'] = $tokenEndpoint;

        return $self;
    }

    /**
     * The JWT's `aud` claim.
     */
    public function withAudience(string $audience): self
    {
        $self = clone $this;
        $self['audience'] = $audience;

        return $self;
    }

    /**
     * The JWT's `iss` claim.
     */
    public function withIssuer(string $issuer): self
    {
        $self = clone $this;
        $self['issuer'] = $issuer;

        return $self;
    }

    /**
     * How many seconds each JWT is valid.
     */
    public function withJWTLifetimeSeconds(int $jwtLifetimeSeconds): self
    {
        $self = clone $this;
        $self['jwtLifetimeSeconds'] = $jwtLifetimeSeconds;

        return $self;
    }

    /**
     * The JWT's `scope` claim. Null when it has none.
     */
    public function withScope(?string $scope): self
    {
        $self = clone $this;
        $self['scope'] = $scope;

        return $self;
    }

    /**
     * The JWT's `sub` claim. Null when it has none.
     */
    public function withSubject(?string $subject): self
    {
        $self = clone $this;
        $self['subject'] = $subject;

        return $self;
    }

    /**
     * The URL that exchanges the JWT for an access token.
     */
    public function withTokenEndpoint(string $tokenEndpoint): self
    {
        $self = clone $this;
        $self['tokenEndpoint'] = $tokenEndpoint;

        return $self;
    }

    /**
     * @param 'oauth2_jwt_bearer' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
