<?php

declare(strict_types=1);

namespace Anthropic\Organization\Academy\Enrollments\AcademyEnrollmentStatus;

enum Type: string
{
    case ENROLLED = 'enrolled';

    case IN_PROGRESS = 'in_progress';

    case COMPLETED = 'completed';

    case WITHDRAWN = 'withdrawn';
}
