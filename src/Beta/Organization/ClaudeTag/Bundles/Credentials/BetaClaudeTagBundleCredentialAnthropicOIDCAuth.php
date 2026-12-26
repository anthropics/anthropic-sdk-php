<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A credential of the type `anthropic_oidc`, which is managed in claude.ai.
 *
 * @phpstan-type BetaClaudeTagBundleCredentialAnthropicOIDCAuthShape = array{
 *   type: 'anthropic_oidc'
 * }
 */
final class BetaClaudeTagBundleCredentialAnthropicOIDCAuth implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleCredentialAnthropicOIDCAuthShape> */
    use SdkModel;

    /** @var 'anthropic_oidc' $type */
    #[Required(type: new ConstantOf('anthropic_oidc'))]
    public string $type = 'anthropic_oidc';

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
     * @param 'anthropic_oidc' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
