<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A credential of the type `aws_sigv4`, which is managed in claude.ai.
 *
 * @phpstan-type BetaClaudeTagBundleCredentialAWSSigV4AuthShape = array{
 *   type: 'aws_sigv4'
 * }
 */
final class BetaClaudeTagBundleCredentialAWSSigV4Auth implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleCredentialAWSSigV4AuthShape> */
    use SdkModel;

    /** @var 'aws_sigv4' $type */
    #[Required(type: new ConstantOf('aws_sigv4'))]
    public string $type = 'aws_sigv4';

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
     * @param 'aws_sigv4' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
