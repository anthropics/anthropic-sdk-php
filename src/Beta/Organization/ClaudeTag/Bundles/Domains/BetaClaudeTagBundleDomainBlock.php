<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\ClaudeTag\Bundles\Domains;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * Refuse the requests.
 *
 * @phpstan-type BetaClaudeTagBundleDomainBlockShape = array{type: 'block'}
 */
final class BetaClaudeTagBundleDomainBlock implements BaseModel
{
    /** @use SdkModel<BetaClaudeTagBundleDomainBlockShape> */
    use SdkModel;

    /** @var 'block' $type */
    #[Required(type: new ConstantOf('block'))]
    public string $type = 'block';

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
     * @param 'block' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
