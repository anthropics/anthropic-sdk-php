<?php

declare(strict_types=1);

namespace Anthropic\Organization\Academy\Enrollments;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-import-type AcademyEnrollmentEnrolledStatusShape from \Anthropic\Organization\Academy\Enrollments\AcademyEnrollmentEnrolledStatus
 * @phpstan-import-type AcademyEnrollmentInProgressStatusShape from \Anthropic\Organization\Academy\Enrollments\AcademyEnrollmentInProgressStatus
 * @phpstan-import-type AcademyEnrollmentCompletedStatusShape from \Anthropic\Organization\Academy\Enrollments\AcademyEnrollmentCompletedStatus
 * @phpstan-import-type AcademyEnrollmentWithdrawnStatusShape from \Anthropic\Organization\Academy\Enrollments\AcademyEnrollmentWithdrawnStatus
 *
 * @phpstan-type AcademyEnrollmentStatusVariants = AcademyEnrollmentEnrolledStatus|AcademyEnrollmentInProgressStatus|AcademyEnrollmentCompletedStatus|AcademyEnrollmentWithdrawnStatus
 * @phpstan-type AcademyEnrollmentStatusShape = AcademyEnrollmentStatusVariants|AcademyEnrollmentEnrolledStatusShape|AcademyEnrollmentInProgressStatusShape|AcademyEnrollmentCompletedStatusShape|AcademyEnrollmentWithdrawnStatusShape
 */
final class AcademyEnrollmentStatus implements ConverterSource
{
    use SdkUnion;

    public static function discriminator(): string
    {
        return 'type';
    }

    /**
     * @return list<string|Converter|ConverterSource>|array<string,string|Converter|ConverterSource>
     */
    public static function variants(): array
    {
        return [
            'enrolled' => AcademyEnrollmentEnrolledStatus::class,
            'in_progress' => AcademyEnrollmentInProgressStatus::class,
            'completed' => AcademyEnrollmentCompletedStatus::class,
            'withdrawn' => AcademyEnrollmentWithdrawnStatus::class,
        ];
    }
}
