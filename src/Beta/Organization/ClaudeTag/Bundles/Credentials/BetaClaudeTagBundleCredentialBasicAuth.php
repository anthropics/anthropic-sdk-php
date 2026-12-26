<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The credential sends a username and password by HTTP Basic authentication. Neither is returned.
 *
 * @phpstan-type BetaClaudeTagBundleCredentialBasicAuthShape = array{type: 'basic'}
 */
final class BetaClaudeTagBundleCredentialBasicAuth implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleCredentialBasicAuthShape> */
    use SdkModel;

    /** @var 'basic' $type */
    #[Required(type: new ConstantOf('basic'))]
    public string $type = 'basic';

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
     * @param 'basic' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
