<?php

declare(strict_types=1);

namespace Anthropic\Beta\Organization\Academy\Enrollments\BetaAcademyEnrollmentStatus;

enum Type: string
{
    case ENROLLED = 'enrolled';

    case IN_PROGRESS = 'in_progress';

    case COMPLETED = 'completed';

    case WITHDRAWN = 'withdrawn';
}
