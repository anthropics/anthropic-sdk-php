<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\SpendLimits;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The member had no per-user limit for this period before the raise. The
 * revert removes this limit, and any inherited limit applies again.
 *
 * @phpstan-type SpendLimitAutoRaiseRevertsToInheritedShape = array{
 *   type: 'inherited'
 * }
 */
final class SpendLimitAutoRaiseRevertsToInherited implements BaseModel
{
    /** @use SdkModel<SpendLimitAutoRaiseRevertsToInheritedShape> */
    use SdkModel;

    /**
     * Always `inherited` for this variant.
     *
     * @var 'inherited' $type
     */
    #[Required(type: new ConstantOf('inherited'))]
    public string $type = 'inherited';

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
     * Always `inherited` for this variant.
     *
     * @param 'inherited' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
