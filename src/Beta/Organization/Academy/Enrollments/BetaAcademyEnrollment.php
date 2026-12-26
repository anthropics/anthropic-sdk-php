<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Academy\Enrollments;

use Anthropic\Core\Attributes\Required;
use Anthropic\Core\Concerns\SdkModel;
use Anthropic\Core\Contracts\BaseModel;
use Anthropic\Core\Conversion\ConstantOf;

/**
 * One member's record in one Claude Academy course.
 *
 * @phpstan-import-type BetaAcademyEnrollmentUserActorShape from \Anthropic\Beta\Organization\Academy\Enrollments\BetaAcademyEnrollmentUserActor
 * @phpstan-import-type BetaAcademyEnrollmentStatusShape from \Anthropic\Beta\Organization\Academy\Enrollments\BetaAcademyEnrollmentStatus
 * @phpstan-import-type BetaAcademyEnrollmentStatusVariants from \Anthropic\Beta\Organization\Academy\Enrollments\BetaAcademyEnrollmentStatus
 *
 * @phpstan-type BetaAcademyEnrollmentShape = array{
 *   id: string,
 *   actor: BetaAcademyEnrollmentUserActor|BetaAcademyEnrollmentUserActorShape,
 *   badgeIssuedAt: \DateTimeInterface|null,
 *   courseID: string,
 *   courseTitle: string|null,
 *   createdAt: \DateTimeInterface,
 *   status: BetaAcademyEnrollmentStatusShape,
 *   type: 'academy_enrollment',
 *   updatedAt: \DateTimeInterface,
 * }
 */
final class BetaAcademyEnrollment implements BaseModel
{
    /** @use SdkModel<BetaAcademyEnrollmentShape> */
    use SdkModel;

    /** @var 'academy_enrollment' $type */
    #[Required(type: new ConstantOf('academy_enrollment'))]
    public string $type = 'academy_enrollment';

    /**
     * Tagged ID of the enrollment (`acen_` prefix).
     */
    #[Required]
    public string $id;

    /**
     * The member whose enrollment this is. Check `type` before reading the other fields, because other types can be added.
     */
    #[Required]
    public BetaAcademyEnrollmentUserActor $actor;

    /**
     * RFC 3339 timestamp of when the member's badge for the course was issued; null while the member has no badge.
     */
    #[Required('badge_issued_at')]
    public ?\DateTimeInterface $badgeIssuedAt;

    /**
     * ID of the course (`acco_` prefix).
     */
    #[Required('course_id')]
    public string $courseID;

    /**
     * The course's current title, in English; null when the course is no longer offered to the organization.
     */
    #[Required('course_title')]
    public ?string $courseTitle;

    /**
     * RFC 3339 timestamp of when the member first enrolled.
     */
    #[Required('created_at')]
    public \DateTimeInterface $createdAt;

    /**
     * How far the member got. Treat a `type` that you do not recognize as not completed.
     *
     * @var BetaAcademyEnrollmentStatusVariants $status
     */
    #[Required(union: BetaAcademyEnrollmentStatus::class)]
    public BetaAcademyEnrollmentEnrolledStatus|BetaAcademyEnrollmentInProgressStatus|BetaAcademyEnrollmentCompletedStatus|BetaAcademyEnrollmentWithdrawnStatus $status;

    /**
     * RFC 3339 timestamp of the latest of: when Claude Academy recorded the enrollment, the last change to `status` or `badge_issued_at`, and when the member moved the enrollment to this organization.
     */
    #[Required('updated_at')]
    public \DateTimeInterface $updatedAt;

    /**
     * `new BetaAcademyEnrollment()` is missing required properties by the API.
     *
     * To enforce required parameters use
     * ```
     * BetaAcademyEnrollment::with(
     *   id: ...,
     *   actor: ...,
     *   badgeIssuedAt: ...,
     *   courseID: ...,
     *   courseTitle: ...,
     *   createdAt: ...,
     *   status: ...,
     *   updatedAt: ...,
     * )
     * ```
     *
     * Otherwise ensure the following setters are called
     *
     * ```
     * (new BetaAcademyEnrollment())
     *   ->withID(...)
     *   ->withActor(...)
     *   ->withBadgeIssuedAt(...)
     *   ->withCourseID(...)
     *   ->withCourseTitle(...)
     *   ->withCreatedAt(...)
     *   ->withStatus(...)
     *   ->withUpdatedAt(...)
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
     *
     * @param BetaAcademyEnrollmentUserActor|BetaAcademyEnrollmentUserActorShape $actor
     * @param BetaAcademyEnrollmentStatusShape $status
     */
    public static function with(
        string $id,
        BetaAcademyEnrollmentUserActor|array $actor,
        ?\DateTimeInterface $badgeIssuedAt,
        string $courseID,
        ?string $courseTitle,
        \DateTimeInterface $createdAt,
        BetaAcademyEnrollmentEnrolledStatus|array|BetaAcademyEnrollmentInProgressStatus|BetaAcademyEnrollmentCompletedStatus|BetaAcademyEnrollmentWithdrawnStatus $status,
        \DateTimeInterface $updatedAt,
    ): self {
        $self = new self;

        $self['id'] = $id;
        $self['actor'] = $actor;
        $self['badgeIssuedAt'] = $badgeIssuedAt;
        $self['courseID'] = $courseID;
        $self['courseTitle'] = $courseTitle;
        $self['createdAt'] = $createdAt;
        $self['status'] = $status;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }

    /**
     * Tagged ID of the enrollment (`acen_` prefix).
     */
    public function withID(string $id): self
    {
        $self = clone $this;
        $self['id'] = $id;

        return $self;
    }

    /**
     * The member whose enrollment this is. Check `type` before reading the other fields, because other types can be added.
     *
     * @param BetaAcademyEnrollmentUserActor|BetaAcademyEnrollmentUserActorShape $actor
     */
    public function withActor(BetaAcademyEnrollmentUserActor|array $actor): self
    {
        $self = clone $this;
        $self['actor'] = $actor;

        return $self;
    }

    /**
     * RFC 3339 timestamp of when the member's badge for the course was issued; null while the member has no badge.
     */
    public function withBadgeIssuedAt(?\DateTimeInterface $badgeIssuedAt): self
    {
        $self = clone $this;
        $self['badgeIssuedAt'] = $badgeIssuedAt;

        return $self;
    }

    /**
     * ID of the course (`acco_` prefix).
     */
    public function withCourseID(string $courseID): self
    {
        $self = clone $this;
        $self['courseID'] = $courseID;

        return $self;
    }

    /**
     * The course's current title, in English; null when the course is no longer offered to the organization.
     */
    public function withCourseTitle(?string $courseTitle): self
    {
        $self = clone $this;
        $self['courseTitle'] = $courseTitle;

        return $self;
    }

    /**
     * RFC 3339 timestamp of when the member first enrolled.
     */
    public function withCreatedAt(\DateTimeInterface $createdAt): self
    {
        $self = clone $this;
        $self['createdAt'] = $createdAt;

        return $self;
    }

    /**
     * How far the member got. Treat a `type` that you do not recognize as not completed.
     *
     * @param BetaAcademyEnrollmentStatusShape $status
     */
    public function withStatus(
        BetaAcademyEnrollmentEnrolledStatus|array|BetaAcademyEnrollmentInProgressStatus|BetaAcademyEnrollmentCompletedStatus|BetaAcademyEnrollmentWithdrawnStatus $status,
    ): self {
        $self = clone $this;
        $self['status'] = $status;

        return $self;
    }

    /**
     * @param 'academy_enrollment' $type
     */
    public function withType(string $type): self
    {
        $self = clone $this;
        $self['type'] = $type;

        return $self;
    }

    /**
     * RFC 3339 timestamp of the latest of: when Claude Academy recorded the enrollment, the last change to `status` or `badge_issued_at`, and when the member moved the enrollment to this organization.
     */
    public function withUpdatedAt(\DateTimeInterface $updatedAt): self
    {
        $self = clone $this;
        $self['updatedAt'] = $updatedAt;

        return $self;
    }
}
