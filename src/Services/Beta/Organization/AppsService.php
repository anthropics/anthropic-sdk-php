<?php

declare(strict_types=1);

namespace Anthropic\Services\Beta\Organization;

use Anthropic\Client;
use Anthropic\ServiceContracts\Beta\Organization\AppsContract;
use Anthropic\Services\Beta\Organization\Apps\ProjectsService;
use Anthropic\Services\Beta\Organization\Apps\ProjectTagKeysService;

final class AppsService implements AppsContract
{
    /**
     * @api
     */
    public AppsRawService $raw;

    /**
     * @api
     */
    public ProjectTagKeysService $projectTagKeys;

    /**
     * @api
     */
    public ProjectsService $projects;

    /**
     * @internal
     */
    public function __construct(private Client $client)
    {
        $this->raw = new AppsRawService($client);
        $this->projectTagKeys = new ProjectTagKeysService($client);
        $this->projects = new ProjectsService($client);
    }
}
