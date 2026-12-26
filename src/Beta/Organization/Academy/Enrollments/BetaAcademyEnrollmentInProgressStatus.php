<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Academy\Enrollments;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The member has started a lesson.
 *
 * @phpstan-type BetaAcademyEnrollmentInProgressStatusShape = array{
 *   type: 'in_progress'
 * }
 */
final class BetaAcademyEnrollmentInProgressStatus implements BaseModel
{
    /** @use SdkModel<BetaAcademyEnrollmentInProgressStatusShape> */
    use SdkModel;

    /** @var 'in_progress' $type */
    #[Required(type: new ConstantOf('in_progress'))]
    public string $type = 'in_progress';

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
     * @param 'in_progress' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
