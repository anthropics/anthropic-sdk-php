<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Academy\Enrollments;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The member has enrolled.
 *
 * @phpstan-type BetaAcademyEnrollmentEnrolledStatusShape = array{type: 'enrolled'}
 */
final class BetaAcademyEnrollmentEnrolledStatus implements BaseModel
{
    /** @use SdkModel<BetaAcademyEnrollmentEnrolledStatusShape> */
    use SdkModel;

    /** @var 'enrolled' $type */
    #[Required(type: new ConstantOf('enrolled'))]
    public string $type = 'enrolled';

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
     * @param 'enrolled' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
