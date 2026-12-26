<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A credential of the type `oauth2_authorization_code`, which is managed in claude.ai.
 *
 * @phpstan-type BetaClaudeTagBundleCredentialOAuth2AuthorizationCodeAuthShape = array{
 *   type: 'oauth2_authorization_code'
 * }
 */
final class BetaClaudeTagBundleCredentialOAuth2AuthorizationCodeAuth implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleCredentialOAuth2AuthorizationCodeAuthShape> */
    use SdkModel;

    /** @var 'oauth2_authorization_code' $type */
    #[Required(type: new ConstantOf('oauth2_authorization_code'))]
    public string $type = 'oauth2_authorization_code';

    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(): self
    {
        return new self;
    }

    /**
     * @param 'oauth2_authorization_code' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
