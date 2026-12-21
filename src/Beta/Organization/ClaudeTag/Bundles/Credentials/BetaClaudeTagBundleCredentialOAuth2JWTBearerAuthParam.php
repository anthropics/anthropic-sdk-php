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
 * Send an access token that Claude Tag gets with a signed JWT (RFC 7523).
 *
 * @phpstan-type BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthParamShape = array{
 *   audience: string,
 *   issuer: string,
 *   privateKey: string,
 *   tokenEndpoint: string,
 *   type: 'oauth2_jwt_bearer',
 *   jwtLifetimeSeconds?: int|null,
 *   scope?: string|null,
 *   subject?: string|null,
 * }
 */
final class BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthParam implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthParamShape> */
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
     * An unencrypted RSA private key in PEM format. Never returned.
     */
    #[Required('private_key')]
    #[Sensitive]
    public string $privateKey;

    /**
     * The HTTPS URL that exchanges the JWT for an access token.
     */
    #[Required('token_endpoint')]
    #[Sensitive]
    public string $tokenEndpoint;

    /**
     * How many seconds each JWT is valid, 1 to 3,600. Defaults to 300.
     */
    #[Optional('jwt_lifetime_seconds', nullable: true)]
    public ?int $jwtLifetimeSeconds;

    /**
     * The JWT's `scope` claim. Null sends none.
     */
    #[Optional(nullable: true)]
    public ?string $scope;

    /**
     * The JWT's `sub` claim. Null sends none.
     */
    #[Optional(nullable: true)]
    public ?string $subject;

    /**
     * `new BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthParam()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthParam::with(
     *   audience: ...,
     *   issuer: ...,
     *   privateKey: ...,
     *   tokenEndpoint: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthParam())
     *   ->withAudience(...)
     *   ->withIssuer(...)
     *   ->withPrivateKey(...)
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
        string $privateKey,
        string $tokenEndpoint,
        ?int $jwtLifetimeSeconds = null,
        ?string $scope = null,
        ?string $subject = null,
    ): self {
        $self = new self;

        $self['audience'] = $audience;
        $self['issuer'] = $issuer;
        $self['privateKey'] = $privateKey;
        $self['tokenEndpoint'] = $tokenEndpoint;

        null !== $jwtLifetimeSeconds && $self['jwtLifetimeSeconds'] = $jwtLifetimeSeconds;
        null !== $scope && $self['scope'] = $scope;
        null !== $subject && $self['subject'] = $subject;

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
     * An unencrypted RSA private key in PEM format. Never returned.
     */
    public function withPrivateKey(string $privateKey): self
    {
        $self = clone $this;
        $self['privateKey'] = $privateKey;

        return $self;
    }

    /**
     * The HTTPS URL that exchanges the JWT for an access token.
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

    /**
     * How many seconds each JWT is valid, 1 to 3,600. Defaults to 300.
     */
    public function withJWTLifetimeSeconds(?int $jwtLifetimeSeconds): self
    {
        $self = clone $this;
        $self['jwtLifetimeSeconds'] = $jwtLifetimeSeconds;

        return $self;
    }

    /**
     * The JWT's `scope` claim. Null sends none.
     */
    public function withScope(?string $scope): self
    {
        $self = clone $this;
        $self['scope'] = $scope;

        return $self;
    }

    /**
     * The JWT's `sub` claim. Null sends none.
     */
    public function withSubject(?string $subject): self
    {
        $self = clone $this;
        $self['subject'] = $subject;

        return $self;
    }
}
