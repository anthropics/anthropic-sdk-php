<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Academy\Enrollments\EnrollmentListParams;

/**
 * Timestamp field to sort by. Defaults to `created_at`. Enrollments with the same timestamp are sorted by `id`.
 */
enum OrderBy: string
{
    case CREATED_AT = 'created_at';

    case UPDATED_AT = 'updated_at';
}
