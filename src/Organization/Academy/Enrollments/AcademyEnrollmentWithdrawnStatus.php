<?php

declare(strict_types=1);

namespace Anthropic\Organization\Academy\Enrollments;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The member has withdrawn from the course.
 *
 * @phpstan-type AcademyEnrollmentWithdrawnStatusShape = array{type: 'withdrawn'}
 */
final class AcademyEnrollmentWithdrawnStatus implements BaseModel
{
    /** @use SdkModel<AcademyEnrollmentWithdrawnStatusShape> */
    use SdkModel;

    /** @var 'withdrawn' $type */
    #[Required(type: new ConstantOf('withdrawn'))]
    public string $type = 'withdrawn';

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
     * @param 'withdrawn' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
