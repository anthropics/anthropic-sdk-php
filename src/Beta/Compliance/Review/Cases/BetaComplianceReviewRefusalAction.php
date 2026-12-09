<?php

declare(strict_types=1);

namespace Anthropic\Beta\Compliance\Review\Cases;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * At least one listed message ended in a refusal.
 *
 * @phpstan-type BetaComplianceReviewRefusalActionShape = array{type: 'refusal'}
 */
final class BetaComplianceReviewRefusalAction implements BaseModel
{
    /** @use SdkModel<BetaComplianceReviewRefusalActionShape> */
    use SdkModel;

    /** @var 'refusal' $type */
    #[Required(type: new ConstantOf('refusal'))]
    public string $type = 'refusal';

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
     * @param 'refusal' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
