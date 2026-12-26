<?php

declare(strict_types=1);

namespace Anthropic\Organization\Academy\Enrollments;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * The member has completed the course.
 *
 * @phpstan-type AcademyEnrollmentCompletedStatusShape = array{
 *   completedAt: \DateTimeInterface|null, type: 'completed'
 * }
 */
final class AcademyEnrollmentCompletedStatus implements BaseModel
{
    /** @use SdkModel<AcademyEnrollmentCompletedStatusShape> */
    use SdkModel;

    /** @var 'completed' $type */
    #[Required(type: new ConstantOf('completed'))]
    public string $type = 'completed';

    /**
     * RFC 3339 timestamp of when the member completed the course; null when the date is not known.
     */
    #[Required('completed_at')]
    public ?\DateTimeInterface $completedAt;

    /**
     * `new AcademyEnrollmentCompletedStatus()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * AcademyEnrollmentCompletedStatus::with(completedAt: ...)
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new AcademyEnrollmentCompletedStatus())->withCompletedAt(...)
     * ```
     */
    public function __construct()
    {
        $this->initialize();
    }

    /**
     * Construct an instance from the required parameters.
     *
     * You must use named parameters to construct any parameters with a default value.
     */
    public static function with(?\DateTimeInterface $completedAt): self
    {
        $self = new self;

        $self['completedAt'] = $completedAt;

        return $self;
    }

    /**
     * RFC 3339 timestamp of when the member completed the course; null when the date is not known.
     */
    public function withCompletedAt(?\DateTimeInterface $completedAt): self
    {
        $self = clone $this;
        $self['completedAt'] = $completedAt;

        return $self;
    }

    /**
     * @param 'completed' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }
}
