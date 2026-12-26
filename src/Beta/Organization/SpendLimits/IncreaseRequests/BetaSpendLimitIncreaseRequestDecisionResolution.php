<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\SpendLimits\IncreaseRequests;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The request was resolved in some way other than automatic approval: an
 * approve or deny call to this API, an admin's action in claude.ai, or an
 * action by Anthropic.
 *
 * @phpstan-type BetaSpendLimitIncreaseRequestDecisionResolutionShape = array{
 *   type: 'decision'
 * }
 */
final class BetaSpendLimitIncreaseRequestDecisionResolution implements BaseModel
{
    /** @use SdkModel<BetaSpendLimitIncreaseRequestDecisionResolutionShape> */
    use SdkModel;

    /**
     * Always `decision` for this variant.
     *
     * @var 'decision' $type
     */
    #[Required(type: new ConstantOf('decision'))]
    public string $type = 'decision';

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
     * Always `decision` for this variant.
     *
     * @param 'decision' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
