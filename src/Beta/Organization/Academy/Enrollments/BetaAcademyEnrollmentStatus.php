<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Academy\Enrollments;

use Anthropic\Core\Concerns\SdkUnion;
use Anthropic\Core\Conversion\Contracts\Converter;
use Anthropic\Core\Conversion\Contracts\ConverterSource;

/**
 * @phpstan-import-type BetaAcademyEnrollmentEnrolledStatusShape from \Anthropic\Beta\Organization\Academy\Enrollments\BetaAcademyEnrollmentEnrolledStatus
 * @phpstan-import-type BetaAcademyEnrollmentInProgressStatusShape from \Anthropic\Beta\Organization\Academy\Enrollments\BetaAcademyEnrollmentInProgressStatus
 * @phpstan-import-type BetaAcademyEnrollmentCompletedStatusShape from \Anthropic\Beta\Organization\Academy\Enrollments\BetaAcademyEnrollmentCompletedStatus
 * @phpstan-import-type BetaAcademyEnrollmentWithdrawnStatusShape from \Anthropic\Beta\Organization\Academy\Enrollments\BetaAcademyEnrollmentWithdrawnStatus
 *
 * @phpstan-type BetaAcademyEnrollmentStatusVariants = BetaAcademyEnrollmentEnrolledStatus|BetaAcademyEnrollmentInProgressStatus|BetaAcademyEnrollmentCompletedStatus|BetaAcademyEnrollmentWithdrawnStatus
 * @phpstan-type BetaAcademyEnrollmentStatusShape = BetaAcademyEnrollmentStatusVariants|BetaAcademyEnrollmentEnrolledStatusShape|BetaAcademyEnrollmentInProgressStatusShape|BetaAcademyEnrollmentCompletedStatusShape|BetaAcademyEnrollmentWithdrawnStatusShape
 */
final class BetaAcademyEnrollmentStatus implements ConverterSource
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
            'enrolled' => BetaAcademyEnrollmentEnrolledStatus::class,
            'in_progress' => BetaAcademyEnrollmentInProgressStatus::class,
            'completed' => BetaAcademyEnrollmentCompletedStatus::class,
            'withdrawn' => BetaAcademyEnrollmentWithdrawnStatus::class,
        ];
    }
}
