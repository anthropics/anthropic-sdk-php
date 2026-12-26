<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Credentials;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * A credential of the type `gcp_iap`, which is managed in claude.ai.
 *
 * @phpstan-type BetaClaudeTagBundleCredentialGCPIAPAuthShape = array{
 *   type: 'gcp_iap'
 * }
 */
final class BetaClaudeTagBundleCredentialGCPIAPAuth implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleCredentialGCPIAPAuthShape> */
    use SdkModel;

    /** @var 'gcp_iap' $type */
    #[Required(type: new ConstantOf('gcp_iap'))]
    public string $type = 'gcp_iap';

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
     * @param 'gcp_iap' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
