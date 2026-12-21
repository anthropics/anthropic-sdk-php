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
 * Send an access token that Claude Tag gets with a signed JWT (RFC 7523). A field left out is unchanged.
 *
 * @phpstan-type BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthUpdateShape = array{
 *   type: 'oauth2_jwt_bearer',
 *   audience?: string|null,
 *   issuer?: string|null,
 *   jwtLifetimeSeconds?: int|null,
 *   privateKey?: string|null,
 *   scope?: string|null,
 *   subject?: string|null,
 *   tokenEndpoint?: string|null,
 * }
 */
final class BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthUpdate implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleCredentialOAuth2JWTBearerAuthUpdateShape> */
    use SdkModel;

    /** @var 'oauth2_jwt_bearer' $type */
    #[Required(type: new ConstantOf('oauth2_jwt_bearer'))]
    public string $type = 'oauth2_jwt_bearer';

    /**
     * The JWT's `aud` claim.
     */
    #[Optional]
    public ?string $audience;

    /**
     * The JWT's `iss` claim.
     */
    #[Optional]
    public ?string $issuer;

    /**
     * How many seconds each JWT is valid, 1 to 3,600. Null resets it to 300.
     */
    #[Optional('jwt_lifetime_seconds', nullable: true)]
    public ?int $jwtLifetimeSeconds;

    /**
     * An unencrypted RSA private key in PEM format. Required when the update changes another field of `auth` or lets the credential match requests that it did not match before. A new key sent alone keeps the current `token_endpoint`, so check that URL first. Never returned.
     */
    #[Optional('private_key')]
    #[Sensitive]
    public ?string $privateKey;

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
     * The HTTPS URL that exchanges the JWT for an access token.
     */
    #[Optional('token_endpoint')]
    #[Sensitive]
    public ?string $tokenEndpoint;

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
        ?string $audience = null,
        ?string $issuer = null,
        ?int $jwtLifetimeSeconds = null,
        ?string $privateKey = null,
        ?string $scope = null,
        ?string $subject = null,
        ?string $tokenEndpoint = null,
    ): self {
        $self = new self;

        null !== $audience && $self['audience'] = $audience;
        null !== $issuer && $self['issuer'] = $issuer;
        null !== $jwtLifetimeSeconds && $self['jwtLifetimeSeconds'] = $jwtLifetimeSeconds;
        null !== $privateKey && $self['privateKey'] = $privateKey;
        null !== $scope && $self['scope'] = $scope;
        null !== $subject && $self['subject'] = $subject;
        null !== $tokenEndpoint && $self['tokenEndpoint'] = $tokenEndpoint;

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
     * How many seconds each JWT is valid, 1 to 3,600. Null resets it to 300.
     */
    public function withJWTLifetimeSeconds(?int $jwtLifetimeSeconds): self
    {
        $self = clone $this;
        $self['jwtLifetimeSeconds'] = $jwtLifetimeSeconds;

        return $self;
    }

    /**
     * An unencrypted RSA private key in PEM format. Required when the update changes another field of `auth` or lets the credential match requests that it did not match before. A new key sent alone keeps the current `token_endpoint`, so check that URL first. Never returned.
     */
    public function withPrivateKey(string $privateKey): self
    {
        $self = clone $this;
        $self['privateKey'] = $privateKey;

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

    /**
     * The HTTPS URL that exchanges the JWT for an access token.
     */
    public function withTokenEndpoint(string $tokenEndpoint): self
    {
        $self = clone $this;
        $self['tokenEndpoint'] = $tokenEndpoint;

        return $self;
    }
}
