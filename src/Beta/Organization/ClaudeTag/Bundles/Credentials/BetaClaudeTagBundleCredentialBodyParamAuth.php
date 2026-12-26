<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A credential of the type `body_param`, which is managed in claude.ai.
 *
 * @phpstan-type BetaClaudeTagBundleCredentialBodyParamAuthShape = array{
 *   type: 'body_param'
 * }
 */
final class BetaClaudeTagBundleCredentialBodyParamAuth implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleCredentialBodyParamAuthShape> */
    use SdkModel;

    /** @var 'body_param' $type */
    #[Required(type: new ConstantOf('body_param'))]
    public string $type = 'body_param';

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
     * @param 'body_param' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
