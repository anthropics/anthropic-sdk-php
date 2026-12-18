<?php

declare(strict_types=1);

namespace Anthropic\Services\Organization;

use Anthropic\Client;
use Anthropic\ServiceContracts\Organization\AcademyContract;
use Anthropic\Services\Organization\Academy\EnrollmentsService;

final class AcademyService implements AcademyContract
{
    /**
     * @api
     */
    public AcademyRawService $raw;

    /**
     * @api
     */
    public EnrollmentsService $enrollments;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new AcademyRawService($client);
        $this->enrollments = new EnrollmentsService($client);
    }
}
