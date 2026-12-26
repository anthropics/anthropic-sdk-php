<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A credential of the type `mcp_oauth`, which is managed in claude.ai.
 *
 * @phpstan-type BetaClaudeTagBundleCredentialMCPOAuthAuthShape = array{
 *   type: 'mcp_oauth'
 * }
 */
final class BetaClaudeTagBundleCredentialMCPOAuthAuth implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleCredentialMCPOAuthAuthShape> */
    use SdkModel;

    /** @var 'mcp_oauth' $type */
    #[Required(type: new ConstantOf('mcp_oauth'))]
    public string $type = 'mcp_oauth';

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
     * @param 'mcp_oauth' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
