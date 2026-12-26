<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization;

use Anthropic\Client;
use Anthropic\ServiceContracts\Beta\Organization\AcademyContract;
use Anthropic\Services\Beta\Organization\Academy\EnrollmentsService;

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
